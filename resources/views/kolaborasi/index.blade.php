@extends('layouts.app')

@section('content')
    <div x-data="{ 
        openModalTambah: false, 
        openModalEdit: false,
        tambahData: { tanggal: '{{ date('Y-m-d') }}', pihak_terlibat: '', pokok_bahasan: '' },
        editData: { id: '', tanggal: '', pihak_terlibat: '', pokok_bahasan: '' }
    }" class="max-w-7xl mx-auto">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Kolaborasi Guru</h1>
            <button @click="openModalTambah = true"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center shadow-md transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                    </path>
                </svg>
                Catatan Kolaborasi Baru
            </button>
        </div>

        @if(session('success'))
            <div
                class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm flex justify-between">
                <span>{{ session('success') }}</span>
                <button @click="this.parentElement.remove()">×</button>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-xs font-bold text-gray-500 uppercase border-b">
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Pihak Terlibat</th>
                        <th class="px-6 py-4">Pokok Bahasan</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kolaborasi as $k)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::parse($k->tanggal)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $k->pihak_terlibat }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($k->pokok_bahasan, 100) }}</td>
                            <td class="px-6 py-4 text-right space-x-3">
                                <button @click="
                                    editData = { 
                                        id: '{{ $k->id }}', 
                                        tanggal: '{{ $k->tanggal }}', 
                                        pihak_terlibat: '{{ addslashes($k->pihak_terlibat) }}', 
                                        pokok_bahasan: '{{ addslashes($k->pokok_bahasan) }}' 
                                    }; 
                                    openModalEdit = true;
                                " class="text-gray-400 hover:text-blue-600 transition">
                                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                </button>

                                <form action="{{ route('kolaborasi.destroy', $k->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus catatan ini?')"
                                        class="text-gray-400 hover:text-red-600 transition">
                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-gray-400">Belum ada catatan kolaborasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div x-show="openModalTambah || openModalEdit" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100">

            <div class="fixed inset-0 bg-black bg-opacity-40 transition-opacity"></div>

            <div class="flex items-center justify-center min-h-screen p-4 text-center">
                <div @click.away="openModalTambah = false; openModalEdit = false"
                    class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 text-left relative z-50 transform transition-all">

                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-gray-800"
                            x-text="openModalEdit ? 'Edit Catatan Kolaborasi' : 'Catatan Kolaborasi Baru'"></h3>
                        <button @click="openModalTambah = false; openModalEdit = false"
                            class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <form
                        :action="openModalEdit ? '{{ url('kolaborasi/update') }}/' + editData.id : '{{ route('kolaborasi.store') }}'"
                        method="POST" class="space-y-4">
                        @csrf

                        <input type="hidden" name="_method" :value="openModalEdit ? 'PUT' : 'POST'">

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold mb-1 text-gray-700">Tanggal</label>
                                <input type="date" name="tanggal"
                                    x-model="openModalEdit ? editData.tanggal : tambahData.tanggal" required
                                    class="w-full border rounded-lg p-2 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500/20">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-1 text-gray-700">Pihak Terlibat</label>
                                <input type="text" name="pihak_terlibat"
                                    x-model="openModalEdit ? editData.pihak_terlibat : tambahData.pihak_terlibat"
                                    placeholder="cth: Guru BK, Orang Tua" required
                                    class="w-full border rounded-lg p-2 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500/20">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1 text-gray-700">Pokok Bahasan</label>
                            <textarea name="pokok_bahasan"
                                x-model="openModalEdit ? editData.pokok_bahasan : tambahData.pokok_bahasan" rows="5"
                                required
                                class="w-full border rounded-lg p-2 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500/20"></textarea>
                        </div>

                        <div class="flex justify-end space-x-3 pt-4 border-t">
                            <button type="button" @click="openModalTambah = false; openModalEdit = false"
                                class="px-6 py-2 border rounded-lg font-medium text-gray-600 hover:bg-gray-50 transition">Batal</button>
                            <button type="submit"
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition shadow-sm"
                                x-text="openModalEdit ? 'Simpan Perubahan' : 'Simpan'"></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection