<?php

namespace App\Http\Controllers;

use App\Models\KolaborasiGuru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KolaborasiController extends Controller
{
    public function index()
    {
        $kolaborasi = DB::table('kolaborasi_guru')->orderBy('tanggal', 'desc')->get();
        return view('kolaborasi.index', compact('kolaborasi'));
    }

    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'tanggal' => 'required|date',
            'pihak_terlibat' => 'required',
            'pokok_bahasan' => 'required'
        ]);

        // 2. Simpan ke database
        // Pastikan Anda sudah menambah kolom created_at & updated_at di database
        // Jika belum, hapus bagian now() di bawah ini
        \DB::table('kolaborasi_guru')->insert([
            'tanggal' => $request->tanggal,
            'pihak_terlibat' => $request->pihak_terlibat,
            'pokok_bahasan' => $request->pokok_bahasan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Catatan kolaborasi berhasil disimpan!');
    }

    public function update(Request $request, $id)
    {
        DB::table('kolaborasi_guru')->where('id', $id)->update([
            'tanggal' => $request->tanggal,
            'pihak_terlibat' => $request->pihak_terlibat,
            'pokok_bahasan' => $request->pokok_bahasan,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Catatan kolaborasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('kolaborasi_guru')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Catatan kolaborasi berhasil dihapus!');
    }
}