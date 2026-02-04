@extends('layout.app')

@section('title', 'Input Disiplin Kerja')

@section('content')
<div class="max-w-7xl mx-auto" x-data="{ 
    openModal: false, 
    form: { 
        id: '', 
        nama: '', 
        nip: '',
        p_telat: 0, 
        p_pulang: 0, 
        p_alpha: 0, 
        p_hukum: 0 
    },
    // Fungsi Hitung Total Otomatis
    get totalPotongan() {
        let total = (parseFloat(this.form.p_telat || 0) + 
                     parseFloat(this.form.p_pulang || 0) + 
                     parseFloat(this.form.p_alpha || 0) + 
                     parseFloat(this.form.p_hukum || 0));
        return total > 100 ? 100 : total.toFixed(2);
    }
}">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rekapitulasi Disiplin Kerja</h1>
            <p class="text-sm text-gray-500">Input manual persentase potongan disiplin pegawai.</p>
        </div>
        
        <form action="{{ route('manual.disiplin') }}" method="GET" class="flex gap-2 bg-white p-2 rounded-lg shadow-sm border border-gray-200">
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
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Telat</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Cepat Plg</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Alpha</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Hukuman</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Total Potongan (Rp)</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($laporan as $row)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xs mr-3">
                                    {{ substr($row->pegawai->nama, 0, 1) }}
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-gray-900">{{ $row->pegawai->nama }}</div>
                                    <div class="text-xs text-gray-500">{{ $row->pegawai->nip }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-600">
                            @if($row->potongan_terlambat_persen > 0) <span class="text-red-600 font-bold">{{ $row->potongan_terlambat_persen }}%</span> @else - @endif
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-600">
                            @if($row->potongan_pulang_cepat_persen > 0) <span class="text-red-600 font-bold">{{ $row->potongan_pulang_cepat_persen }}%</span> @else - @endif
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-600">
                            @if($row->potongan_alpha_persen > 0) <span class="text-red-600 font-bold">{{ $row->potongan_alpha_persen }}%</span> @else - @endif
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-600">
                            @if($row->hukuman_disiplin_persen > 0) <span class="bg-red-100 text-red-800 px-2 py-0.5 rounded text-xs font-bold">{{ $row->hukuman_disiplin_persen }}%</span> @else - @endif
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <div class="text-sm font-bold text-red-600">Rp {{ number_format($row->total_potongan_rupiah, 0, ',', '.') }}</div>
                            <div class="text-[10px] text-gray-400">dari TPP 40%</div>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <button @click="openModal = true; form = { 
                                id: '{{ $row->id }}', 
                                nama: '{{ $row->pegawai->nama }}',
                                nip: '{{ $row->pegawai->nip }}',
                                p_telat: '{{ $row->potongan_terlambat_persen }}',
                                p_pulang: '{{ $row->potongan_pulang_cepat_persen }}',
                                p_alpha: '{{ $row->potongan_alpha_persen }}',
                                p_hukum: '{{ $row->hukuman_disiplin_persen }}'
                            }" 
                            class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-primary hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary shadow-sm transition">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Input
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
            
            <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border-2 border-gray-300">
                
                <div class="bg-gray-50 px-4 py-3 border-b-2 border-gray-300 sm:px-6 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">Input Pelanggaran Disiplin</h3>
                        <p class="text-xs text-gray-500 mt-1"><span x-text="form.nama"></span> (<span x-text="form.nip"></span>)</p>
                    </div>
                    <button @click="openModal = false" class="text-gray-400 hover:text-gray-500">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form :action="'/manual/disiplin/' + form.id" method="POST">
                    @csrf @method('PUT')
                    
                    <div class="px-4 py-5 sm:p-6 space-y-6">
                        
                        <div>
                            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 border-b-2 border-gray-300 pb-1">1. Indikator Absensi</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Terlambat (%)</label>
                                    <div class="relative rounded-md shadow-sm">
                                        <input type="number" step="0.01" name="potongan_terlambat_persen" x-model="form.p_telat" class="focus:ring-primary focus:border-primary block w-full sm:text-sm border-2 border-gray-300 rounded-md" placeholder="0">
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">%</span>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Pulang Cepat (%)</label>
                                    <div class="relative rounded-md shadow-sm">
                                        <input type="number" step="0.01" name="potongan_pulang_cepat_persen" x-model="form.p_pulang" class="focus:ring-primary focus:border-primary block w-full sm:text-sm border-2 border-gray-300 rounded-md" placeholder="0">
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 border-b-2 border-gray-300 pb-1">2. Pelanggaran Berat</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-red-700 mb-1">Tanpa Keterangan / Alpha (%)</label>
                                    <div class="relative rounded-md shadow-sm">
                                        <input type="number" step="0.01" name="potongan_alpha_persen" x-model="form.p_alpha" class="focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-2 border-red-300 rounded-md bg-red-50" placeholder="0">
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                            <span class="text-red-500 sm:text-sm">%</span>
                                        </div>
                                    </div>
                                    <p class="text-[10px] text-gray-400 mt-1">*Biasanya 3% per hari tidak hadir</p>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-red-700 mb-1">Hukuman Disiplin (SK)</label>
                                    <div class="relative rounded-md shadow-sm">
                                        <input type="number" step="0.01" name="hukuman_disiplin_persen" x-model="form.p_hukum" class="focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-2 border-red-300 rounded-md bg-red-50" placeholder="0">
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                            <span class="text-red-500 sm:text-sm">%</span>
                                        </div>
                                    </div>
                                    <div class="flex gap-2 mt-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-gray-100 text-gray-800 border border-gray-400">Ringan (10%)</span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-gray-100 text-gray-800 border border-gray-400">Sedang (20%)</span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-gray-100 text-gray-800 border border-gray-400">Berat (30%+)</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg flex justify-between items-center border-2 border-gray-300">
                            <span class="text-sm font-bold text-gray-700">Total Persentase Potongan:</span>
                            <span class="text-xl font-bold text-primary" x-text="totalPotongan + '%'">0%</span>
                        </div>

                    </div>

                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t-2 border-gray-300">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border-2 border-primary shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm">
                            Simpan Perubahan
                        </button>
                        <button type="button" @click="openModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border-2 border-gray-400 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection