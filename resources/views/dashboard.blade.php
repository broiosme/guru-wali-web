@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">

        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Dashboard Wali Kelas</h1>
                <p class="text-sm text-gray-500">Ringkasan kondisi kelas hari ini, {{ date('d F Y') }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('jurnal.index') }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-blue-700 transition shadow-sm">
                    + Input Jurnal
                </a>

                <a href="{{ route('konsultasi.index') }}"
                    class="bg-amber-500 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-amber-600 transition shadow-sm">
                    + Catat Konsultasi
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="text-xs font-bold text-gray-400 uppercase">Hadir Hari Ini</div>
                <div class="text-2xl font-black text-green-500">
                    {{ $hadirHariIni }} <span class="text-xs text-gray-400">/ {{ $totalSiswa }}</span>
                </div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="text-xs font-bold text-gray-400 uppercase">Total Alpha (Bulan Ini)</div>
                <div class="text-2xl font-black text-red-500">{{ $stats['alpha'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="text-xs font-bold text-gray-400 uppercase">Jurnal Dibuat</div>
                <div class="text-2xl font-black text-blue-500">{{ $stats['total_jurnal'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="text-xs font-bold text-gray-400 uppercase">Kasus Konsultasi</div>
                <div class="text-2xl font-black text-amber-500">{{ $stats['total_konsultasi'] }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="md:col-span-2 space-y-4">
                <h3 class="font-bold text-gray-700 flex items-center">
                    <span class="p-1.5 bg-red-100 rounded-lg mr-2">
                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                    </span>
                    Siswa Butuh Perhatian (Prioritas)
                </h3>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="p-4 text-xs font-bold text-gray-400 uppercase">Nama Siswa</th>
                                <th class="p-4 text-xs font-bold text-gray-400 uppercase text-center">Alpha</th>
                                <th class="p-4 text-xs font-bold text-gray-400 uppercase">Status Terakhir</th>
                                <th class="p-4 text-xs font-bold text-gray-400 uppercase text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($siswaBermasalah as $siswa)
                                <tr>
                                    <td class="p-4">
                                        <div class="font-bold text-gray-700">{{ $siswa->nama_siswa }}</div>
                                        <div class="text-[10px] text-gray-400">Perlu tindak lanjut segera</div>
                                    </td>
                                    <td class="p-4 text-center">
                                        <span class="bg-red-100 text-red-600 px-2 py-1 rounded-md text-xs font-bold">
                                            {{ $siswa->total_alpha }}x
                                        </span>
                                    </td>
                                    <td class="p-4">
                                        <span class="text-xs px-2 py-1 bg-amber-100 text-amber-600 rounded-full font-medium">
                                            Prioritas
                                        </span>
                                    </td>
                                    <td class="p-4 text-center">
                                        <a href="{{ route('laporan.index', ['nama_siswa' => $siswa->nama_siswa]) }}"
                                            class="text-blue-600 hover:underline text-xs font-bold">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-8 text-center text-gray-400 italic text-sm">
                                        Belum ada siswa dengan catatan Alpha bulan ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="p-4 bg-gray-50 text-center">
                        <a href="#" class="text-xs text-gray-500 hover:text-blue-600 font-medium">Lihat Semua Siswa
                            Bermasalah →</a>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="font-bold text-gray-700 flex items-center">
                    <span class="p-1.5 bg-blue-100 rounded-lg mr-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </span>
                    Aktivitas Terbaru
                </h3>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="space-y-6">
                        @forelse($jurnalTerbaru as $jurnal)
                            <div
                                class="flex gap-3 relative before:absolute before:left-[11px] before:top-8 before:bottom-[-20px] before:w-[2px] before:bg-gray-50 last:before:hidden">
                                <div
                                    class="w-6 h-6 bg-blue-500 rounded-full flex-shrink-0 flex items-center justify-center border-4 border-white shadow-sm">
                                    <div class="w-1.5 h-1.5 bg-white rounded-full"></div>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-gray-800">Jurnal: {{ $jurnal->nama_siswa }}</div>
                                    <p class="text-[11px] text-gray-500 mt-0.5">{{ Str::limit($jurnal->tindak_lanjut, 50) }}</p>
                                    <span class="text-[10px] text-gray-400">{{ $jurnal->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 italic">Belum ada aktivitas jurnal.</p>
                        @endforelse

                        @foreach($konsultasiTerbaru as $kon)
                            <div class="flex gap-3">
                                <div
                                    class="w-6 h-6 bg-amber-500 rounded-full flex-shrink-0 flex items-center justify-center border-4 border-white shadow-sm">
                                    <div class="w-1.5 h-1.5 bg-white rounded-full"></div>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-gray-800">Konsultasi: {{ $kon->nama_siswa }}</div>
                                    <p class="text-[11px] text-gray-500 mt-0.5">{{ Str::limit($kon->permasalahan, 50) }}</p>
                                    <span class="text-[10px] text-gray-400">{{ $kon->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection