@extends('layouts.app')

@section('content')
<style>
    /* CSS UNTUK TAMPILAN LAYAR (UI) */
    .no-print { display: block; }

    @media print {
        /* 1. RESET HALAMAN */
        @page {
            size: portrait; /* Paksa mode portrait */
            margin: 1cm 1.5cm;
        }

        /* 2. SEMBUNYIKAN ELEMEN INTERAKTIF */
        .no-print, nav, aside, form, button, .sidebar, footer {
            display: none !important;
        }

        /* 3. MENGATASI MASALAH SCROLL & TERPOTONG */
        body, html {
            height: auto !important;
            overflow: visible !important;
            background: white !important;
        }

        .max-w-7xl {
            max-width: 100% !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Menghilangkan scrollbar di dalam riwayat */
        .max-h-96 {
            max-height: none !important;
            overflow: visible !important;
        }

        /* 4. MERAPIKAN KARTU STATISTIK */
        .grid {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 10px !important;
        }

        .bg-white {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
            break-inside: avoid; /* Mencegah kartu terpotong antar halaman */
        }

        /* 5. FIX TANDA TANGAN */
        .signature-wrapper {
            margin-top: 50px !important;
            display: flex !important;
            justify-content: space-between !important;
            page-break-inside: avoid;
        }

        .signature-box {
            text-align: center;
            width: 200px;
        }

        .signature-space {
            height: 80px; /* Memberi jarak antara tulisan jabatan dan nama */
        }
    }
</style>

<div class="max-w-7xl mx-auto space-y-6 pb-12">
    
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 no-print">
        <form action="{{ route('laporan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Pilih Siswa</label>
                <select name="nama_siswa" class="w-full border rounded-lg p-2.5 bg-gray-50 outline-none">
                    <option value="">-- Rekapitulasi Keseluruhan --</option>
                    @foreach($siswa as $s)
                        <option value="{{ $s->nama }}" {{ $selectedSiswa == $s->nama ? 'selected' : '' }}>{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-lg font-bold hover:bg-blue-700 transition">Tampilkan Laporan</button>
            </div>
        </form>
    </div>

    <div class="space-y-6">
        <div class="border-b pb-2 flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold text-gray-800">
                    {{ $selectedSiswa ? 'Rekapitulasi Perkembangan: ' . $selectedSiswa : 'Rekapitulasi Keseluruhan Siswa' }}
                </h2>
                <p class="text-sm text-gray-500">Periode: January 2026</p> </div>
            <button onclick="window.print()" class="no-print bg-gray-800 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                Cetak Laporan
            </button>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <div class="bg-white p-6 rounded-xl border border-gray-100 text-center">
                <div class="text-2xl font-bold text-gray-800">{{ $stats['total_jurnal'] }}</div>
                <div class="text-xs font-bold text-gray-400 uppercase mt-1">Jurnal Individu</div>
            </div>
            <div class="bg-white p-6 rounded-xl border border-gray-100 text-center">
                <div class="text-2xl font-bold text-gray-800">0</div> 
                <div class="text-xs font-bold text-gray-400 uppercase mt-1">Jurnal Kelompok</div>
            </div>
            <div class="bg-white p-6 rounded-xl border border-gray-100 text-center">
                <div class="text-2xl font-bold text-gray-800">{{ $stats['total_konsultasi'] }}</div>
                <div class="text-xs font-bold text-gray-400 uppercase mt-1">Konsultasi</div>
            </div>
        </div>

        <h3 class="text-sm font-bold text-gray-600 uppercase tracking-wider mt-6">Rekapitulasi Presensi Siswa</h3>
        <div class="grid grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl border border-gray-100 text-center">
                <div class="text-xl font-bold text-green-500">{{ $stats['hadir'] }}</div>
                <div class="text-xs font-bold text-gray-400 uppercase">Hadir</div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-gray-100 text-center">
                <div class="text-xl font-bold text-yellow-500">{{ $stats['sakit'] }}</div>
                <div class="text-xs font-bold text-gray-400 uppercase">Sakit</div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-gray-100 text-center">
                <div class="text-xl font-bold text-blue-500">{{ $stats['izin'] }}</div>
                <div class="text-xs font-bold text-gray-400 uppercase">Izin</div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-gray-100 text-center">
                <div class="text-xl font-bold text-red-500">{{ $stats['alpha'] }}</div>
                <div class="text-xs font-bold text-gray-400 uppercase">Alpha</div>
            </div>
        </div>
    </div>

    @if($selectedSiswa)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4">
        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <h4 class="font-bold text-gray-800 mb-4 border-b pb-2">• Riwayat Tindak Lanjut</h4> <div class="space-y-4 max-h-96">
                @forelse($jurnal_individu as $j)
                <div class="text-sm border-b border-gray-50 pb-2">
                    <span class="font-bold text-gray-400">{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m') }}</span>
                    <p class="text-gray-700 mt-1">{{ $j->tindak_lanjut }}</p>
                    <span class="text-[10px] px-2 py-0.5 bg-gray-100 rounded text-gray-500 uppercase">{{ $j->presensi }}</span>
                </div>
                @empty
                <p class="text-gray-400 text-sm italic">Belum ada data jurnal.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <h4 class="font-bold text-gray-800 mb-4 border-b pb-2">• Catatan Permasalahan</h4>
            <div class="space-y-4 max-h-96">
                @forelse($konsultasi as $k)
                <div class="text-sm p-3 bg-gray-50 rounded-lg">
                    <span class="text-xs font-bold text-amber-600">{{ \Carbon\Carbon::parse($k->tanggal)->format('d/m/Y') }}</span>
                    <p class="text-gray-600 mt-1 italic">"{{ $k->permasalahan }}"</p>
                </div>
                @empty
                <p class="text-gray-400 text-sm italic">Belum ada riwayat konsultasi.</p>
                @endforelse
            </div>
        </div>
    </div>
    @endif

    <div class="hidden print:block signature-wrapper">
        <div class="signature-box">
            <p class="text-sm">Mengetahui,</p>
            <p class="text-sm font-bold">Kepala Sekolah</p>
            <div class="signature-space"></div>
            <p class="text-sm font-bold underline">__________________________</p>
            <p class="text-xs text-gray-500 uppercase">NIP. ...........................</p>
        </div>
        <div class="signature-box">
            <p class="text-sm">Sidoarjo, {{ date('d F Y') }}</p>
            <p class="text-sm font-bold">Wali Kelas</p>
            <div class="signature-space"></div>
            <p class="text-sm font-bold underline">__________________________</p>
            <p class="text-xs text-gray-500 uppercase">NIP. ...........................</p>
        </div>
    </div>

</div>
@endsection