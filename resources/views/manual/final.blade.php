@extends('layout.app')

@section('title', 'Laporan Hasil Akhir')

@section('content')
<div class="max-w-full mx-auto">
    
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rekapitulasi Akhir TPP</h1>
            <p class="text-sm text-gray-500">Laporan final setelah perhitungan Kinerja, Disiplin, Pajak, dan BPJS.</p>
        </div>
        <a href="{{ route('laporan.cetak_rekap') }}?bulan={{$bulan}}&tahun={{$tahun}}" target="_blank" class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700 flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak PDF
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-xs">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th rowspan="2" class="px-3 py-3 text-left border-r border-gray-600">PEGAWAI</th>
                        <th rowspan="2" class="px-3 py-3 text-right border-r border-gray-600">TPP BASIC</th>
                        <th colspan="2" class="px-3 py-1 text-center border-b border-gray-600 bg-blue-900">KINERJA (60%)</th>
                        <th colspan="3" class="px-3 py-1 text-center border-b border-gray-600 bg-indigo-900">DISIPLIN (40%)</th>
                        <th colspan="3" class="px-3 py-1 text-center border-b border-gray-600 bg-gray-700">NETTO</th>
                    </tr>
                    <tr>
                        <th class="px-2 py-2 text-center bg-blue-800">SKP</th>
                        <th class="px-2 py-2 text-right bg-blue-800">Rupiah</th>
                        
                        <th class="px-2 py-2 text-right bg-indigo-800">Pagu 40%</th>
                        <th class="px-2 py-2 text-right bg-red-900 text-red-100">Pot. Absen</th>
                        <th class="px-2 py-2 text-right bg-indigo-800 font-bold">Hasil Disiplin</th>

                        <th class="px-2 py-2 text-right bg-gray-600">Total Kotor</th>
                        <th class="px-2 py-2 text-right bg-red-800">Pot. Wajib (BPJS+PPh)</th>
                        <th class="px-2 py-2 text-right bg-green-700 font-bold text-white">DITERIMA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($laporan as $row)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-3 py-3 font-medium text-gray-900 border-r">
                            {{ $row->pegawai->nama }}<br>
                            <span class="text-[10px] text-gray-500">{{ $row->pegawai->nip }}</span>
                        </td>

                        <td class="px-3 py-3 text-right text-gray-500 border-r">
                            {{ number_format($row->tpp_basic, 0, ',', '.') }}
                        </td>

                        <td class="px-3 py-3 text-center border-r text-blue-600 font-bold bg-blue-50/30">
                            {{ $row->nilai_kinerja_skp }}%
                        </td>
                        <td class="px-3 py-3 text-right border-r font-bold text-blue-700 bg-blue-50/30">
                            {{ number_format($row->tpp_kinerja_60, 0, ',', '.') }}
                        </td>

                        <td class="px-3 py-3 text-right text-gray-400">
                            {{ number_format($row->tpp_basic * 0.40, 0, ',', '.') }}
                        </td>
                        <td class="px-3 py-3 text-right text-red-600 bg-red-50/30">
                            ({{ number_format($row->total_potongan_rupiah, 0, ',', '.') }})
                        </td>
                        <td class="px-3 py-3 text-right font-bold text-indigo-700 border-r bg-indigo-50/30">
                            {{ number_format($row->tpp_disiplin_40 - $row->total_potongan_rupiah, 0, ',', '.') }}
                        </td>

                        <td class="px-3 py-3 text-right font-bold bg-gray-100">
                            {{ number_format($row->tpp_diterima, 0, ',', '.') }}
                        </td>
                        <td class="px-3 py-3 text-right text-red-600">
                            ({{ number_format($row->bpjs_1_persen + $row->pph_21, 0, ',', '.') }})
                        </td>
                        <td class="px-3 py-3 text-right font-bold text-white bg-green-600 text-sm">
                            {{ number_format($row->total_bersih, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection