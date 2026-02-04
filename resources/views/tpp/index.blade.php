@extends('layout.app')

@section('title', 'Perhitungan TPP')

@section('content')
<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rekapitulasi TPP</h1>
            <p class="text-sm text-gray-500">Periode: {{ date('F Y', mktime(0, 0, 0, $bulan, 10)) }}</p>
        </div>
        
        <form action="{{ route('tpp.hitung') }}" method="POST" class="flex gap-3">
            @csrf
            <select name="bulan" class="border-gray-300 rounded-lg text-sm shadow-sm focus:border-primary focus:ring-primary">
                @for ($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ $i == $bulan ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $i, 10)) }}
                    </option>
                @endfor
            </select>
            <select name="tahun" class="border-gray-300 rounded-lg text-sm shadow-sm focus:border-primary focus:ring-primary">
                <option value="2025" {{ $tahun == '2025' ? 'selected' : '' }}>2025</option>
                <option value="2026" {{ $tahun == '2026' ? 'selected' : '' }}>2026</option>
            </select>
            
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-blue-800 shadow-sm transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                Hitung Ulang TPP
            </button>
        </form>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
        <p class="font-bold">Sukses!</p>
        <p>{{ session('success') }}</p>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Pegawai</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider">TPP Dasar</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider bg-gray-700">Kinerja (60%)</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider bg-gray-700">Disiplin (40%)</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-red-300">Potongan</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-green-300 font-bold">Total Diterima</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($laporan as $data)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900">{{ $data->pegawai->nama }}</div>
                            <div class="text-xs text-gray-500">{{ $data->pegawai->nip }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-600">
                            Rp {{ number_format($data->tpp_basic, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-600 bg-gray-50">
                            Rp {{ number_format($data->tpp_kinerja_60, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-600 bg-gray-50">
                            Rp {{ number_format($data->tpp_disiplin_40, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-red-600 font-medium">
                            - Rp {{ number_format($data->total_potongan_rupiah, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-green-700 font-bold">
                            Rp {{ number_format($data->tpp_diterima, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                            <p>Data TPP belum dihitung untuk periode ini.</p>
                            <p class="text-sm mt-1">Klik tombol <b>"Hitung Ulang TPP"</b> di atas.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection