@extends('layout.app')

@section('title', 'Input Penilaian Kinerja')

@section('content')
<div class="max-w-7xl mx-auto" x-data="{ 
    openModal: false, 
    form: { 
        id: '', 
        nama: '', 
        nip: '',
        jabatan: '',
        pagu_kinerja: 0, // Nilai Rupiah Max (60%)
        nilai_skp: 100   // Inputan User
    },
    // Hitung estimasi rupiah realtime di modal
    get estimasiRupiah() {
        let persen = parseFloat(this.form.nilai_skp || 0);
        if(persen > 100) persen = 100;
        let hasil = (persen / 100) * this.form.pagu_kinerja;
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(hasil);
    }
}">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rekapitulasi Kinerja (60%)</h1>
            <p class="text-sm text-gray-500">Input nilai SKP pegawai untuk menghitung besaran TPP Kinerja.</p>
        </div>
        
        <form action="{{ route('manual.kinerja') }}" method="GET" class="flex gap-2 bg-white p-2 rounded-lg shadow-sm border border-gray-200">
            <select name="bulan" class="border-gray-300 rounded-md text-sm focus:ring-primary focus:border-primary">
                @for ($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $i, 10)) }}</option>
                @endfor
            </select>
            <select name="tahun" class="border-gray-300 rounded-md text-sm focus:ring-primary focus:border-primary">
                <option value="2025" {{ $tahun == '2025' ? 'selected' : '' }}>2025</option>
                <option value="2026" {{ $tahun == '2026' ? 'selected' : '' }}>2026</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm hover:bg-gray-900 transition">Filter</button>
        </form>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Pegawai</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jabatan</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider bg-blue-50">Pagu Kinerja (60%)</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider bg-yellow-50">Capaian SKP</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider bg-green-50">Realisasi (Rp)</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($laporan as $row)
                    @php 
                        $maxKinerja = $row->pegawai->tpp_basic * 0.60;
                    @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-xs mr-3">
                                    {{ substr($row->pegawai->nama, 0, 1) }}
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-gray-900">{{ $row->pegawai->nama }}</div>
                                    <div class="text-xs text-gray-500">{{ $row->pegawai->nip }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $row->pegawai->jabatan }}
                            <div class="text-[10px] text-gray-400">Kelas: {{ $row->pegawai->kelas_jabatan }}</div>
                        </td>
                        <td class="px-6 py-4 text-right text-sm text-gray-500 bg-blue-50/30">
                            Rp {{ number_format($maxKinerja, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center bg-yellow-50/30">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $row->nilai_kinerja_skp >= 90 ? 'bg-green-100 text-green-800' : 
                                  ($row->nilai_kinerja_skp >= 75 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ $row->nilai_kinerja_skp }}%
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-sm font-bold text-green-700 bg-green-50/30">
                            Rp {{ number_format($row->tpp_kinerja_60, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <button @click="openModal = true; form = { 
                                id: '{{ $row->id }}', 
                                nama: '{{ $row->pegawai->nama }}',
                                nip: '{{ $row->pegawai->nip }}',
                                jabatan: '{{ $row->pegawai->jabatan }}',
                                pagu_kinerja: '{{ $maxKinerja }}',
                                nilai_skp: '{{ $row->nilai_kinerja_skp }}'
                            }" 
                            class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-primary hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary shadow-sm transition">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Input Nilai
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="openModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-cloak>
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            
            <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="openModal = false">
                <div class="absolute inset-0 bg-gray-900 opacity-75"></div>
            </div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            
            <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full">
                
                <div class="bg-gray-50 px-4 py-3 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Input Capaian Kinerja</h3>
                    <button @click="openModal = false" class="text-gray-400 hover:text-gray-500">✕</button>
                </div>

                <form :action="'/manual/kinerja/' + form.id" method="POST">
                    @csrf @method('PUT')
                    
                    <div class="p-6 space-y-6">
                        
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                            <h4 class="text-sm font-bold text-gray-800" x-text="form.nama"></h4>
                            <p class="text-xs text-gray-500 mb-2" x-text="form.jabatan"></p>
                            <div class="flex justify-between items-center pt-2 border-t border-blue-200">
                                <span class="text-xs text-gray-600">Pagu Kinerja (60%):</span>
                                <span class="text-sm font-bold text-blue-700" x-text="new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(form.pagu_kinerja)"></span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nilai SKP (%)</label>
                            <div class="flex items-center">
                                <input type="number" step="0.01" max="100" min="0" name="nilai_kinerja_skp" x-model="form.nilai_skp" 
                                    class="block w-full text-center text-3xl font-bold border-gray-300 rounded-lg focus:ring-primary focus:border-primary p-3 text-gray-800" 
                                    placeholder="100">
                                <span class="ml-3 text-2xl font-bold text-gray-400">%</span>
                            </div>
                            <p class="text-xs text-gray-400 mt-2 text-center">Masukkan nilai antara 0 - 100</p>
                        </div>

                        <div class="bg-green-50 p-4 rounded-lg border border-green-200 text-center">
                            <span class="block text-xs font-bold text-green-800 uppercase tracking-wide">Estimasi TPP Kinerja Diterima</span>
                            <span class="block text-2xl font-bold text-green-700 mt-1" x-text="estimasiRupiah">Rp 0</span>
                        </div>
                    </div>

                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-200">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm">
                            Simpan Nilai
                        </button>
                        <button type="button" @click="openModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection