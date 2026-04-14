<?php

namespace App\Http\Controllers;

use App\Models\DaftarSiswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Ambil data dari tabel daftar_siswa
        $siswa = DaftarSiswa::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%");
        })->get();

        return view('siswa.index', compact('siswa'));
    }

    public function store(Request $request)
    {
        // Validasi data input
        $validated = $request->validate([
            'nis' => 'required|unique:daftar_siswa,nis|max:20',
            'nama' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
        ]);

        // Simpan ke database
        DaftarSiswa::create($validated);

        // Kembali ke halaman daftar siswa dengan pesan sukses
        return redirect()->route('siswa.index')->with('success', 'Siswa baru berhasil ditambahkan!');
    }

    public function update(Request $request, $nis)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kelas' => 'required',
            'jurusan' => 'required',
        ]);

        $siswa = DaftarSiswa::findOrFail($nis);
        $siswa->update([
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
        ]);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui');
    }

    public function destroy($nis)
    {
        // Cari data siswa berdasarkan NIS
        $siswa = DaftarSiswa::findOrFail($nis);

        // Hapus data
        $siswa->delete();

        // Redirect kembali dengan pesan sukses
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}