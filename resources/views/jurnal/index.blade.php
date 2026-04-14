@extends('layouts.app')

@section('content')
<div x-data="{ 
    openModalTambah: false, 
    openModalEdit: false,
    openModalKelompok: false,
    openModalEditKelompok: false,
    activeTab: '{{ session('tab') ?? 'individu' }}',
    editData: { id: '', tanggal: '', nama_siswa: '', presensi: '', tindak_lanjut: '' },
    editDataKelompok: { id: '', tanggal: '', topik_kegiatan: '', tindak_lanjut: '' }
}" class="max-w-7xl mx-auto">
    
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Jurnal Pendampingan</h1>
            <p class="text-sm text-gray-500">Catat dan pantau perkembangan asistensi siswa individu maupun kelompok.</p>
        </div>
        
        <button @click="activeTab === 'individu' ? openModalTambah = true : openModalKelompok = true" 
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center shadow-sm transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            <span x-text="activeTab === 'individu' ? 'Tambah Jurnal Individu' : 'Tambah Jurnal Kelompok'"></span>
        </button>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded shadow-sm flex justify-between items-center">
            <span>{{ session('success') }}</span>
            <button class="text-green-500 hover:text-green-700" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    <div class="flex space-x-8 border-b border-gray-200 mb-6">
        <button @click="activeTab = 'individu'" 
            :class="activeTab === 'individu' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
            class="px-1 py-4 border-b-2 font-semibold text-sm transition outline-none">
            Jurnal Individu
        </button>
        <button @click="activeTab = 'kelompok'" 
            :class="activeTab === 'kelompok' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
            class="px-1 py-4 border-b-2 font-semibold text-sm transition outline-none">
            Jurnal Kelompok
        </button>
    </div>

    <div x-show="activeTab === 'individu'" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 text-xs font-bold text-gray-500 uppercase border-b border-gray-100">
                    <th class="px-6 py-4">Tanggal</th>
                    <th class="px-6 py-4">Nama Siswa</th>
                    <th class="px-6 py-4 text-center">Presensi</th>
                    <th class="px-6 py-4">Tindak Lanjut</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($jurnalIndividu as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $item->nama_siswa }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-bold 
                            {{ $item->presensi == 'hadir' ? 'bg-green-100 text-green-700' : ($item->presensi == 'alpha' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ strtoupper($item->presensi) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($item->tindak_lanjut, 50) }}</td>
                    <td class="px-6 py-4 text-right space-x-3">
                        <button @click="
                            editData = { 
                                id: '{{ $item->id }}', 
                                tanggal: '{{ $item->tanggal }}', 
                                nama_siswa: '{{ $item->nama_siswa }}', 
                                presensi: '{{ $item->presensi }}', 
                                tindak_lanjut: '{{ addslashes($item->tindak_lanjut) }}' 
                            }; 
                            openModalEdit = true;
                        " class="text-gray-400 hover:text-blue-600 transition">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>

                        <form action="{{ route('jurnal.destroyIndividu', $item->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus data ini?')" class="text-gray-400 hover:text-red-600 transition">
                                <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-10 text-center text-gray-400">Belum ada data jurnal individu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div x-show="activeTab === 'kelompok'" style="display: none;" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 text-xs font-bold text-gray-500 uppercase border-b border-gray-100">
                    <th class="px-6 py-4">Tanggal</th>
                    <th class="px-6 py-4">Topik Kegiatan</th>
                    <th class="px-6 py-4">Tindak Lanjut</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @php $jurnalKelompok = \DB::table('jurnal_pendampingan_kelompok')->orderBy('tanggal', 'desc')->get(); @endphp
                @forelse($jurnalKelompok as $kel)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($kel->tanggal)->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $kel->topik_kegiatan }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($kel->tindak_lanjut, 50) }}</td>
                    <td class="px-6 py-4 text-right space-x-3">
                        <button @click="
                            editDataKelompok = { 
                                id: '{{ $kel->id }}', 
                                tanggal: '{{ $kel->tanggal }}', 
                                topik_kegiatan: '{{ addslashes($kel->topik_kegiatan) }}', 
                                tindak_lanjut: '{{ addslashes($kel->tindak_lanjut) }}' 
                            }; 
                            openModalEditKelompok = true;
                        " class="text-gray-400 hover:text-blue-600 transition">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>

                        <form action="{{ route('jurnal.destroyKelompok', $kel->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus data kelompok ini?')" class="text-gray-400 hover:text-red-600 transition">
                                <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-10 text-center text-gray-400">Belum ada data jurnal kelompok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div x-show="openModalTambah" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition>
        <div class="fixed inset-0 bg-black bg-opacity-40 transition-opacity"></div>
        <div class="flex items-center justify-center min-h-screen p-4 text-left">
            <div class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 relative z-50">
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h3 class="text-xl font-bold text-gray-800">Tambah Jurnal Individu</h3>
                    <button @click="openModalTambah = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                </div>
                <form action="{{ route('jurnal.storeIndividu') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full border rounded-lg p-2 bg-gray-50 focus:ring-2 focus:ring-blue-500/20 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Nama Siswa</label>
                        <select name="nama_siswa" required class="w-full border rounded-lg p-2 bg-gray-50 outline-none">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($siswa as $s) <option value="{{ $s->nama }}">{{ $s->nama }}</option> @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Presensi</label>
                        <select name="presensi" class="w-full border rounded-lg p-2 bg-gray-50 outline-none">
                            <option value="hadir">Hadir</option>
                            <option value="sakit">Sakit</option>
                            <option value="izin">Izin</option>
                            <option value="alpha">Alpha</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Tindak Lanjut</label>
                        <textarea name="tindak_lanjut" rows="3" required class="w-full border rounded-lg p-2 bg-gray-50 focus:ring-2 focus:ring-blue-500/20 outline-none"></textarea>
                    </div>
                    <div class="flex justify-end space-x-3 pt-4 border-t">
                        <button type="button" @click="openModalTambah = false" class="px-6 py-2 border rounded-lg font-medium text-gray-600">Batal</button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700">Simpan Jurnal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div x-show="openModalEdit" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition>
        <div class="fixed inset-0 bg-black bg-opacity-40 transition-opacity"></div>
        <div class="flex items-center justify-center min-h-screen p-4 text-left">
            <div class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 relative z-50">
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h3 class="text-xl font-bold text-gray-800">Edit Jurnal Individu</h3>
                    <button @click="openModalEdit = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                </div>
                <form :action="'{{ url('jurnal/update-individu') }}/' + editData.id" method="POST" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Tanggal</label>
                        <input type="date" name="tanggal" x-model="editData.tanggal" required class="w-full border rounded-lg p-2 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Nama Siswa</label>
                        <select name="nama_siswa" x-model="editData.nama_siswa" required class="w-full border rounded-lg p-2 bg-gray-50 outline-none">
                            @foreach($siswa as $s) <option value="{{ $s->nama }}">{{ $s->nama }}</option> @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Presensi</label>
                        <select name="presensi" x-model="editData.presensi" class="w-full border rounded-lg p-2 bg-gray-50 outline-none">
                            <option value="hadir">Hadir</option>
                            <option value="sakit">Sakit</option>
                            <option value="izin">Izin</option>
                            <option value="alpha">Alpha</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Tindak Lanjut</label>
                        <textarea name="tindak_lanjut" x-model="editData.tindak_lanjut" rows="3" required class="w-full border rounded-lg p-2 bg-gray-50 focus:ring-2 focus:ring-blue-500/20 outline-none"></textarea>
                    </div>
                    <div class="flex justify-end space-x-3 pt-4 border-t">
                        <button type="button" @click="openModalEdit = false" class="px-6 py-2 border rounded-lg font-medium text-gray-600">Batal</button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div x-show="openModalKelompok" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition>
        <div class="fixed inset-0 bg-black bg-opacity-40 transition-opacity"></div>
        <div class="flex items-center justify-center min-h-screen p-4 text-left">
            <div class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 relative z-50">
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h3 class="text-xl font-bold text-gray-800">Tambah Jurnal Kelompok</h3>
                    <button @click="openModalKelompok = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                </div>
                <form action="{{ route('jurnal.storeKelompok') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full border rounded-lg p-2 bg-gray-50 focus:ring-2 focus:ring-blue-500/20 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Topik Kegiatan</label>
                        <input type="text" name="topik_kegiatan" placeholder="Misal: Bimbingan PKL" required class="w-full border rounded-lg p-2 bg-gray-50 focus:ring-2 focus:ring-blue-500/20 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Tindak Lanjut / Hasil</label>
                        <textarea name="tindak_lanjut" rows="4" required class="w-full border rounded-lg p-2 bg-gray-50 focus:ring-2 focus:ring-blue-500/20 outline-none"></textarea>
                    </div>
                    <div class="flex justify-end space-x-3 pt-4 border-t">
                        <button type="button" @click="openModalKelompok = false" class="px-6 py-2 border rounded-lg font-medium text-gray-600">Batal</button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div x-show="openModalEditKelompok" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition>
        <div class="fixed inset-0 bg-black bg-opacity-40 transition-opacity"></div>
        <div class="flex items-center justify-center min-h-screen p-4 text-left">
            <div class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 relative z-50">
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h3 class="text-xl font-bold text-gray-800">Edit Jurnal Kelompok</h3>
                    <button @click="openModalEditKelompok = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                </div>
                <form :action="'{{ url('jurnal/update-kelompok') }}/' + editDataKelompok.id" method="POST" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Tanggal</label>
                        <input type="date" name="tanggal" x-model="editDataKelompok.tanggal" required class="w-full border rounded-lg p-2 bg-gray-50 focus:ring-2 focus:ring-blue-500/20 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Topik Kegiatan</label>
                        <input type="text" name="topik_kegiatan" x-model="editDataKelompok.topik_kegiatan" required class="w-full border rounded-lg p-2 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Tindak Lanjut / Hasil</label>
                        <textarea name="tindak_lanjut" x-model="editDataKelompok.tindak_lanjut" rows="4" required class="w-full border rounded-lg p-2 bg-gray-50 focus:ring-2 focus:ring-blue-500/20 outline-none"></textarea>
                    </div>
                    <div class="flex justify-end space-x-3 pt-4 border-t">
                        <button type="button" @click="openModalEditKelompok = false" class="px-6 py-2 border rounded-lg font-medium text-gray-600">Batal</button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection