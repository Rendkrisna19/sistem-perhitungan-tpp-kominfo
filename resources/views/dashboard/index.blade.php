@extends('layout.app')

@section('title', 'Dashboard Realtime')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<div class="max-w-7xl mx-auto space-y-6">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Command Center TPP</h1>
            <p class="text-sm text-gray-500 mt-1">
                Data Terakhir: <span class="font-bold text-primary">{{ \Carbon\Carbon::parse($targetDate)->translatedFormat('l, d F Y') }}</span>
            </p>
        </div>
        <div class="mt-4 md:mt-0 text-right">
            <div id="liveClock" class="text-3xl font-mono font-bold text-gray-900 tracking-widest">00:00:00</div>
            <p class="text-xs text-gray-400 uppercase tracking-wide">Waktu Server (WIB)</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl p-6 text-white shadow-lg shadow-blue-200">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Pegawai</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $totalPegawai }}</h3>
                </div>
                <div class="p-2 bg-white/20 rounded-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-blue-100">
                <span class="bg-blue-500/50 px-2 py-0.5 rounded text-xs mr-2">Aktif</span>
                Data Master
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Hadir Hari Ini</p>
                    <div class="flex items-end gap-2 mt-2">
                        <h3 class="text-3xl font-bold text-gray-800">{{ $hadirCount }}</h3>
                        <span class="text-sm font-medium {{ $persenHadir > 80 ? 'text-green-500' : 'text-yellow-500' }} mb-1">
                            ({{ $persenHadir }}%)
                        </span>
                    </div>
                </div>
                <div class="p-2 bg-green-50 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-1.5 mt-4">
                <div class="bg-green-500 h-1.5 rounded-full transition-all duration-1000" style="width: {{ $persenHadir }}%"></div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Terlambat (>07:30)</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $telatCount }}</h3>
                </div>
                <div class="p-2 bg-orange-50 rounded-lg">
                    <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-4">Perlu pembinaan disiplin</p>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Beban Anggaran</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2 truncate">Rp {{ number_format($totalAnggaran / 1000000, 1, ',', '.') }} Jt</h3>
                </div>
                <div class="p-2 bg-purple-50 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-4">Estimasi Maksimal (Basic)</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Tren Kehadiran (7 Hari Terakhir)</h3>
            <div id="attendanceChart" class="w-full h-80"></div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Top 5 Sering Terlambat</h3>
            <div class="overflow-y-auto max-h-80 pr-2">
                @forelse($topTelat as $user)
                <div class="flex items-center gap-4 mb-4 p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition">
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-600 font-bold text-sm">
                        {{ substr($user->nama, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-900 truncate">{{ $user->nama }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ $user->jabatan }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold text-red-600">{{ $user->total_telat }}x</p>
                        <p class="text-[10px] text-gray-400">Bulan Ini</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-10 text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-sm">Tidak ada data terlambat bulan ini.</p>
                </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

<script>
    // 1. JAM DIGITAL REALTIME
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', { hour12: false });
        document.getElementById('liveClock').textContent = timeString;
    }
    setInterval(updateClock, 1000);
    updateClock(); // Run immediately

    // 2. CONFIG CHART (APEXCHARTS)
    var options = {
        series: [{
            name: 'Hadir Tepat Waktu',
            data: @json($chartHadir)
        }, {
            name: 'Terlambat',
            data: @json($chartTelat)
        }],
        chart: {
            type: 'area',
            height: 320,
            toolbar: { show: false },
            zoom: { enabled: false }
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2 },
        colors: ['#10B981', '#F59E0B'], // Hijau & Orange
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.1,
                stops: [0, 90, 100]
            }
        },
        xaxis: {
            categories: @json($chartLabels),
            tooltip: { enabled: false }
        },
        yaxis: {
            tickAmount: 5,
        },
        legend: {
            position: 'top',
            horizontalAlign: 'right',
        },
        grid: {
            borderColor: '#f3f4f6',
        }
    };

    var chart = new ApexCharts(document.querySelector("#attendanceChart"), options);
    chart.render();
</script>
@endsection