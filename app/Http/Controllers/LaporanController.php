<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $siswa = DB::table('daftar_siswa')->orderBy('nama', 'asc')->get();
        $selectedSiswa = $request->input('nama_siswa');

        $jurnal_individu = [];
        $konsultasi = [];
        $stats = [
            'total_jurnal' => 0,
            'total_konsultasi' => 0,
            'hadir' => 0,
            'sakit' => 0,
            'izin' => 0,
            'alpha' => 0
        ];

        if ($selectedSiswa) {
            // JIKA MEMILIH SALAH SATU SISWA
            $jurnal_individu = DB::table('jurnal_pendampingan_individu')
                ->where('nama_siswa', $selectedSiswa)
                ->orderBy('tanggal', 'desc')
                ->get();

            $konsultasi = DB::table('konsultasi')
                ->where('nama_siswa', $selectedSiswa)
                ->orderBy('tanggal', 'desc')
                ->get();
        } else {
            // JIKA REKAPITULASI KESELURUHAN (SEMUA SISWA)
            $jurnal_individu = DB::table('jurnal_pendampingan_individu')->get();
            $konsultasi = DB::table('konsultasi')->get();
        }

        // Hitung Statistik (Otomatis menyesuaikan apakah 1 siswa atau semua siswa)
        $stats['total_jurnal'] = $jurnal_individu->count();
        $stats['total_konsultasi'] = $konsultasi->count();
        $stats['hadir'] = $jurnal_individu->where('presensi', 'hadir')->count();
        $stats['sakit'] = $jurnal_individu->where('presensi', 'sakit')->count();
        $stats['izin'] = $jurnal_individu->where('presensi', 'izin')->count();
        $stats['alpha'] = $jurnal_individu->where('presensi', 'alpha')->count();

        return view('laporan.index', compact('siswa', 'jurnal_individu', 'konsultasi', 'selectedSiswa', 'stats'));
    }
}