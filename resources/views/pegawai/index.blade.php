@extends('layout.app')

@section('title', 'Data Pegawai')

@section('content')
<div class="max-w-7xl mx-auto" x-data="{ openModal: false, editMode: false, form: { id: '', nip: '', nama: '', jabatan: '', kelas: '', tpp: '' } }">
    
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Master Data Pegawai</h1>
        <button @click="openModal = true; editMode = false; form = {id:'', nip:'', nama:'', jabatan:'', kelas:'', tpp:''}" class="bg-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-800">
            + Tambah Pegawai
        </button>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
            <h3 class="font-bold text-gray-700">Daftar Pegawai</h3>
            <form method="GET" class="flex gap-2">
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari NIP / Nama..." class="border-gray-300 rounded-md text-sm">
                <button type="submit" class="bg-gray-700 text-white px-3 py-1 rounded text-sm">Cari</button>
            </form>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIP & Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jabatan</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">TPP Basic</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($pegawais as $p)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-gray-900">{{ $p->nama }}</div>
                        <div class="text-xs text-gray-500">{{ $p->nip }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $p->jabatan }} <br>
                        <span class="text-xs text-gray-400">Kelas: {{ $p->kelas_jabatan }}</span>
                    </td>
                    <td class="px-6 py-4 text-right text-sm font-bold text-gray-800">
                        Rp {{ number_format($p->tpp_basic, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <button @click="openModal = true; editMode = true; form = { id: '{{ $p->id }}', nip: '{{ $p->nip }}', nama: '{{ $p->nama }}', jabatan: '{{ $p->jabatan }}', kelas: '{{ $p->kelas_jabatan }}', tpp: '{{ $p->tpp_basic }}' }" class="text-blue-600 hover:text-blue-900 text-sm font-medium mr-3">Edit</button>
                        
                        <form action="{{ route('pegawai.destroy', $p->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus? Data absensi & laporan terkait juga akan hilang.');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-6 py-4">{{ $pegawais->links() }}</div>
    </div>

    <div x-show="openModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" @click="openModal = false">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <form :action="editMode ? '/pegawai/' + form.id : '/pegawai'" method="POST" class="p-6">
                    @csrf
                    <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>

                    <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4" x-text="editMode ? 'Edit Pegawai' : 'Tambah Pegawai'"></h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">NIP</label>
                            <input type="text" name="nip" x-model="form.nip" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <input type="text" name="nama" x-model="form.nama" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jabatan</label>
                            <input type="text" name="jabatan" x-model="form.jabatan" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary" required>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kelas Jabatan</label>
                                <input type="number" name="kelas_jabatan" x-model="form.kelas" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">TPP Basic (Rp)</label>
                                <input type="number" name="tpp_basic" x-model="form.tpp" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary" required>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 sm:mt-6 flex gap-3">
                        <button type="button" @click="openModal = false" class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:text-sm">Batal</button>
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-blue-800 focus:outline-none sm:text-sm">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection