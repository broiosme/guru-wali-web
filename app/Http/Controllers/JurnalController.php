<?php

namespace App\Http\Controllers;

use App\Models\JurnalIndividu;
use App\Models\DaftarSiswa;
use Illuminate\Http\Request;

class JurnalController extends Controller
{
    public function index()
    {
        // Mengambil jurnal individu dengan relasi siswa (jika ada)
        $jurnalIndividu = JurnalIndividu::orderBy('tanggal', 'desc')->get();
        $siswa = DaftarSiswa::all(); // Untuk dropdown di modal tambah

        return view('jurnal.index', compact('jurnalIndividu', 'siswa'));
    }

    public function storeIndividu(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama_siswa' => 'required|string|max:255',
            'presensi' => 'required|string',
            'tindak_lanjut' => 'required|string',
        ]);

        JurnalIndividu::create($request->all());

        return redirect()->back()->with('success', 'Jurnal individu berhasil ditambahkan');
    }

    public function destroyIndividu($id)
    {
        // Cari daa jurnal berdasarkan ID
        $jurnal = JurnalIndividu::findOrFail($id);

        // Hapus data
        $jurnal->delete();

        // Kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Catatan jurnal individu berhasil dihapus.');
    }

    public function updateIndividu(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama_siswa' => 'required|string',
            'presensi' => 'required|string',
            'tindak_lanjut' => 'required|string',
        ]);

        $jurnal = JurnalIndividu::findOrFail($id);
        $jurnal->update($request->all());

        return redirect()->back()->with('success', 'Catatan jurnal individu berhasil diperbarui');
    }

    public function storeKelompok(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'topik_kegiatan' => 'required|string|max:255',
            'tindak_lanjut' => 'required|string',
        ]);

        \DB::table('jurnal_pendampingan_kelompok')->insert([
            'tanggal' => $request->tanggal,
            'topik_kegiatan' => $request->topik_kegiatan, // Sesuaikan nama kolom
            'tindak_lanjut' => $request->tindak_lanjut,   // Sesuaikan nama kolom
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Data kelompok berhasil disimpan!')->with('tab', 'kelompok');
    }

    public function destroyKelompok($id)
    {
        \DB::table('jurnal_pendampingan_kelompok')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data kelompok berhasil dihapus!')->with('tab', 'kelompok');
    }

    public function updateKelompok(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'topik_kegiatan' => 'required|string',
            'tindak_lanjut' => 'required|string',
        ]);

        \DB::table('jurnal_pendampingan_kelompok')
            ->where('id', $id)
            ->update([
                'tanggal' => $request->tanggal,
                'topik_kegiatan' => $request->topik_kegiatan,
                'tindak_lanjut' => $request->tindak_lanjut,
                'updated_at' => now(),
            ]);

       return redirect()->back()->with('success', 'Data kelompok berhasil diperbarui!')->with('tab', 'kelompok');
    }
}