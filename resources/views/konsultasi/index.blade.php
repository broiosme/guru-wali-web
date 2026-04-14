@extends('layouts.app')

@section('content')
    <div x-data="{ 
                        openModalTambah: false, 
                openModalEdit: false,
                editData: { id: '', tanggal: '', nama_siswa: '', kelas: '', jurusan: '', permasalahan: '' },

                // Data semua siswa dari database dikonversi ke JSON
                daftarSiswa: {{ json_encode($siswa) }},

                // Fungsi Auto-Fill untuk Modal Tambah
                autoFillTambah(nama) {
                    const siswa = this.daftarSiswa.find(s => s.nama === nama);
                    if (siswa) {
                        // Kita perlu cara untuk mengisi input kelas & jurusan di form tambah
                        // Maka kita buatkan variabel penampung untuk form tambah
                        this.formTambah.kelas = siswa.kelas;
                        this.formTambah.jurusan = siswa.jurusan;
                    }
                },

                // Variabel penampung form tambah agar bisa di-bind
                formTambah: { kelas: '', jurusan: '' }
            }" class="max-w-7xl mx-auto">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Konsultasi</h1>
            <button @click="openModalTambah = true"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center shadow-md transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                    </path>
                </svg>
                Tambah Konsultasi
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
                        <th class="px-6 py-4">Nama Siswa</th>
                        <th class="px-6 py-4">Kelas</th>
                        <th class="px-6 py-4">Jurusan</th>
                        <th class="px-6 py-4">Permasalahan</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($konsultasi as $k)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::parse($k->tanggal)->translatedFormat('d F Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $k->nama_siswa }}</td>
                            <td class="px-6 py-4 text-sm">{{ $k->kelas }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $k->jurusan }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($k->permasalahan, 50) }}</td>
                            <td class="px-6 py-4 text-center space-x-2">
                                <button @click="
                                                                    editData = { 
                                                                        id: '{{ $k->id }}', 
                                                                        tanggal: '{{ $k->tanggal }}', 
                                                                        nama_siswa: '{{ $k->nama_siswa }}', 
                                                                        kelas: '{{ $k->kelas }}', 
                                                                        jurusan: '{{ $k->jurusan }}', 
                                                                        permasalahan: '{{ addslashes($k->permasalahan) }}' 
                                                                    }; 
                                                                    openModalEdit = true;
                                                                " class="p-1 text-gray-400 hover:text-blue-600">
                                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                </button>
                                <form action="{{ route('konsultasi.destroy', $k->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus data ini?')"
                                        class="p-1 text-gray-400 hover:text-red-600">
                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-400">Belum ada data konsultasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div x-show="openModalTambah" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition>
            <div class="fixed inset-0 bg-black bg-opacity-40 transition-opacity"></div>
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 relative">
                    <h3 class="text-xl font-bold mb-4">Tambah Konsultasi</h3>
                    <form action="{{ route('konsultasi.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold mb-1">Tanggal</label>
                                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                                    class="w-full border rounded-lg p-2 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-1">Nama Siswa</label>
                                <select name="nama_siswa" required @change="autoFillTambah($event.target.value)"
                                    class="w-full border rounded-lg p-2 bg-gray-50 outline-none">
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($siswa as $s)
                                        <option value="{{ $s->nama }}">{{ $s->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold mb-1">Kelas</label>
                                <input type="text" name="kelas" x-model="formTambah.kelas" readonly
                                    class="w-full border rounded-lg p-2 bg-gray-100 cursor-not-allowed outline-none"
                                    placeholder="Otomatis...">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-1">Jurusan</label>
                                <input type="text" name="jurusan" x-model="formTambah.jurusan" readonly
                                    class="w-full border rounded-lg p-2 bg-gray-100 cursor-not-allowed outline-none"
                                    placeholder="Otomatis...">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold mb-1">Permasalahan</label>
                            <textarea name="permasalahan" rows="3" required
                                class="w-full border rounded-lg p-2 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                        <div class="flex justify-end space-x-3 pt-4">
                            <button type="button" @click="openModalTambah = false"
                                class="px-4 py-2 border rounded-lg">Batal</button>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div x-show="openModalEdit" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition>
            <div class="fixed inset-0 bg-black bg-opacity-40 transition-opacity"></div>
            <div class="flex items-center justify-center min-h-screen p-4">
                <div @click.away="openModalEdit = false"
                    class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 relative z-50">
                    <h3 class="text-xl font-bold mb-4">Edit Konsultasi</h3>

                    <form :action="'{{ url('konsultasi/update') }}/' + editData.id" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold mb-1 text-gray-700">Tanggal</label>
                                <input type="date" name="tanggal" x-model="editData.tanggal" required
                                    class="w-full border rounded-lg p-2 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500/20">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-1 text-gray-700">Nama Siswa</label>
                                <select name="nama_siswa" x-model="editData.nama_siswa" required
                                    class="w-full border rounded-lg p-2 bg-gray-50 outline-none">
                                    @foreach($siswa as $s)
                                        <option value="{{ $s->nama }}">{{ $s->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold mb-1 text-gray-700">Kelas</label>
                                <select name="kelas" x-model="editData.kelas" required
                                    class="w-full border rounded-lg p-2 bg-gray-50 outline-none">
                                    <option value="X">X</option>
                                    <option value="XI">XI</option>
                                    <option value="XII">XII</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-1 text-gray-700">Jurusan</label>
                                <select name="jurusan" x-model="editData.jurusan" required
                                    class="w-full border rounded-lg p-2 bg-gray-50 outline-none">
                                    <option value="Akuntansi dan Keuangan Lembaga">Akuntansi</option>
                                    <option value="Rekayasa Perangkat Lunak">RPL</option>
                                    <option value="Teknik Komputer Jaringan">TKJ</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1 text-gray-700">Permasalahan</label>
                            <textarea name="permasalahan" x-model="editData.permasalahan" rows="4" required
                                class="w-full border rounded-lg p-2 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500/20"></textarea>
                        </div>

                        <div class="flex justify-end space-x-3 pt-4 border-t">
                            <button type="button" @click="openModalEdit = false"
                                class="px-6 py-2 border rounded-lg font-medium text-gray-600">Batal</button>
                            <button type="submit"
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition shadow-sm">Simpan
                                Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection