@extends('layouts.app')

@section('content')
<div x-data="{ 
    openModalTambah: false, 
    openModalEdit: false,
    editData: { nis: '', nama: '', kelas: '', jurusan: '' }
}" class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Siswa</h1>
        <button @click="openModalTambah = true" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center shadow-sm transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Tambah Siswa
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden p-6">
        
        <form action="{{ route('siswa.index') }}" method="GET" class="mb-6 relative max-w-sm">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama..." 
                class="block w-full pl-10 pr-3 py-2 border border-gray-200 rounded-lg bg-gray-50 focus:bg-white focus:ring-blue-500 focus:border-blue-500 text-sm outline-none transition">
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                        <th class="px-4 py-3">NIS</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3">Jurusan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($siswa as $s)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-4 text-sm text-gray-600">{{ $s->nis }}</td>
                        <td class="px-4 py-4 text-sm font-medium text-gray-800">{{ $s->nama }}</td>
                        <td class="px-4 py-4 text-sm text-gray-600">{{ $s->kelas }}</td>
                        <td class="px-4 py-4 text-sm text-gray-600">{{ $s->jurusan }}</td>
                        <td class="px-4 py-4 text-right space-x-4">
                            <button @click="
                                editData = { 
                                    nis: '{{ $s->nis }}', 
                                    nama: '{{ $s->nama }}', 
                                    kelas: '{{ $s->kelas }}', 
                                    jurusan: '{{ $s->jurusan }}' 
                                }; 
                                openModalEdit = true;
                            " class="text-gray-400 hover:text-blue-600 transition">
                                <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <form action="{{ route('siswa.destroy', $s->nis) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus data siswa ini?')" class="text-gray-400 hover:text-red-600 transition">
                                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500 text-sm">Data tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="openModalTambah" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition>
        <div class="fixed inset-0 bg-black bg-opacity-40 transition-opacity"></div>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div @click.away="openModalTambah = false" class="bg-white rounded-xl shadow-xl max-w-2xl w-full p-6 relative z-50 transition-all">
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h3 class="text-xl font-bold text-gray-800">Siswa Baru</h3>
                    <button @click="openModalTambah = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <form action="{{ route('siswa.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">NIS</label>
                            <input type="text" name="nis" required class="w-full border border-gray-200 rounded-lg bg-gray-50 p-2 focus:bg-white outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama</label>
                            <input type="text" name="nama" required class="w-full border border-gray-200 rounded-lg bg-gray-50 p-2 focus:bg-white outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Kelas</label>
                            <select name="kelas" required class="w-full border border-gray-200 rounded-lg bg-gray-50 p-2 outline-none">
                                <option value="X">X</option>
                                <option value="XI" selected>XI</option>
                                <option value="XII">XII</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Jurusan</label>
                            <select name="jurusan" required class="w-full border border-gray-200 rounded-lg bg-gray-50 p-2 outline-none">
                                <option>Akuntansi dan Keuangan Lembaga</option>
                                <option>Rekayasa Perangkat Lunak</option>
                                <option>Teknik Komputer dan Jaringan</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3 pt-6 border-t">
                        <button type="button" @click="openModalTambah = false" class="px-6 py-2 border rounded-lg text-gray-600 hover:bg-gray-50 font-medium transition">Batal</button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium shadow-sm transition">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div x-show="openModalEdit" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition>
        <div class="fixed inset-0 bg-black bg-opacity-40 transition-opacity"></div>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div @click.away="openModalEdit = false" class="bg-white rounded-xl shadow-xl max-w-2xl w-full p-6 relative z-50 transition-all">
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h3 class="text-xl font-bold text-gray-800">Edit Data Siswa</h3>
                    <button @click="openModalEdit = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <form :action="'{{ url('siswa') }}/' + editData.nis" method="POST" class="space-y-4">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-400 mb-1">NIS (Permanen)</label>
                            <input type="text" :value="editData.nis" disabled class="w-full border border-gray-200 rounded-lg bg-gray-100 p-2 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama</label>
                            <input type="text" name="nama" x-model="editData.nama" required class="w-full border border-gray-200 rounded-lg bg-gray-50 p-2 focus:bg-white outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Kelas</label>
                            <select name="kelas" x-model="editData.kelas" required class="w-full border border-gray-200 rounded-lg bg-gray-50 p-2 outline-none">
                                <option value="X">X</option>
                                <option value="XI">XI</option>
                                <option value="XII">XII</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Jurusan</label>
                            <select name="jurusan" x-model="editData.jurusan" required class="w-full border border-gray-200 rounded-lg bg-gray-50 p-2 outline-none">
                                <option value="Akuntansi dan Keuangan Lembaga">Akuntansi dan Keuangan Lembaga</option>
                                <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                                <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3 pt-6 border-t">
                        <button type="button" @click="openModalEdit = false" class="px-6 py-2 border rounded-lg text-gray-600 hover:bg-gray-50 font-medium transition">Batal</button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium shadow-sm transition">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection