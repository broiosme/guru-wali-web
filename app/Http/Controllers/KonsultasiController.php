<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KonsultasiController extends Controller
{
    public function index()
    {
        $konsultasi = DB::table('konsultasi')->orderBy('tanggal', 'desc')->get();
        // Mengambil data siswa untuk dropdown di modal tambah/edit
        $siswa = DB::table('daftar_siswa')->select('nama', 'kelas', 'jurusan')->get();
        
        return view('konsultasi.index', compact('konsultasi', 'siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
            'permasalahan' => 'required'
        ]);

        DB::table('konsultasi')->insert([
            'tanggal' => $request->tanggal,
            'nama_siswa' => $request->nama_siswa,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'permasalahan' => $request->permasalahan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Konsultasi berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        DB::table('konsultasi')->where('id', $id)->update([
            'tanggal' => $request->tanggal,
            'nama_siswa' => $request->nama_siswa,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'permasalahan' => $request->permasalahan,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Konsultasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('konsultasi')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Konsultasi berhasil dihapus!');
    }
}