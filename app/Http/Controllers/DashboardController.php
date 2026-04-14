<?php

namespace App\Http\Controllers;

use App\Models\DaftarSiswa;
use Illuminate\Http\Request;
use App\Models\JurnalIndividu; // Pastikan nama model sesuai
use App\Models\Konsultasi;    // Pastikan nama model sesuai
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = date('Y-m-d');

        // 1. Hitung Kehadiran Hari Ini (berdasarkan Jurnal Individu)
        $hadirHariIni = JurnalIndividu::where('tanggal', $hariIni)->where('presensi', 'Hadir')->count();

        // Asumsi total siswa di kelas Anda adalah 36 (silakan ganti sesuai jumlah asli)
        $totalSiswa = DaftarSiswa::count() ?: 36;

        // 2. Ambil Aktivitas Terbaru (Gabungan Jurnal & Konsultasi)
        // Kita ambil 3 jurnal terakhir dan 2 konsultasi terakhir, lalu kita tampilkan
        $jurnalTerbaru = JurnalIndividu::latest()->take(3)->get();
        $konsultasiTerbaru = Konsultasi::latest()->take(2)->get();

        // 3. Statistik Ringkasan (Tetap seperti sebelumnya)
        $stats = [
            'alpha' => JurnalIndividu::where('presensi', 'Alpha')->count(),
            'total_jurnal' => JurnalIndividu::count(),
            'total_konsultasi' => Konsultasi::count(),
        ];

        // 4. Siswa Butuh Perhatian (Alpha Terbanyak)
        $siswaBermasalah = JurnalIndividu::where('presensi', 'Alpha')
            ->select('nama_siswa', DB::raw('count(*) as total_alpha'))
            ->groupBy('nama_siswa')
            ->orderBy('total_alpha', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'stats',
            'siswaBermasalah',
            'hadirHariIni',
            'totalSiswa',
            'jurnalTerbaru',
            'konsultasiTerbaru'
        ));
    }
}