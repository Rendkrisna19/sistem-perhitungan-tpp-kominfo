<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\Absensi;
use App\Models\TppReport;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. CARI TANGGAL TERAKHIR DATA ABSENSI (Agar dashboard tidak 0 jika hari ini blm upload)
        $lastDate = Absensi::max('tanggal');
        $targetDate = $lastDate ? Carbon::parse($lastDate) : Carbon::today();
        
        // 2. STATISTIK UTAMA (CARD)
        $totalPegawai = Pegawai::count();
        $totalAnggaran = Pegawai::sum('tpp_basic');
        
        // Data Absensi Pada Tanggal Target
        $hadirCount = Absensi::whereDate('tanggal', $targetDate)->whereNotNull('jam_masuk')->count();
        $telatCount = Absensi::whereDate('tanggal', $targetDate)
                            ->whereNotNull('jam_masuk')
                            ->get()
                            ->filter(function($absen) {
                                // Hitung manual cepat apakah telat > 07:30 (Asumsi default)
                                return $absen->jam_masuk > '07:30:00';
                            })->count();
        
        // Persentase Kehadiran
        $persenHadir = $totalPegawai > 0 ? round(($hadirCount / $totalPegawai) * 100) : 0;

        // 3. DATA GRAFIK: TREN 7 HARI TERAKHIR
        // Kita ambil 7 tanggal terakhir yang ada datanya
        $chartDates = Absensi::select('tanggal')
                        ->distinct()
                        ->orderBy('tanggal', 'desc')
                        ->limit(7)
                        ->pluck('tanggal')
                        ->reverse()
                        ->values();

        $chartHadir = [];
        $chartTelat = [];
        $chartLabels = [];

        foreach ($chartDates as $date) {
            $tgl = Carbon::parse($date);
            $chartLabels[] = $tgl->format('d M');
            
            $h = Absensi::whereDate('tanggal', $date)->whereNotNull('jam_masuk')->count();
            // Query telat sederhana (bisa disesuaikan logicnya)
            $t = Absensi::whereDate('tanggal', $date)
                        ->whereNotNull('jam_masuk')
                        ->where('jam_masuk', '>', '07:30:00') // Asumsi jam masuk baku
                        ->count();
            
            $chartHadir[] = $h;
            $chartTelat[] = $t;
        }

        // 4. TOP 5 PEGAWAI PALING SERING TELAT (Bulan Ini)
        // Ini fitur manajerial yang sangat berguna
        $bulanIni = $targetDate->month;
        $tahunIni = $targetDate->year;

        $topTelat = DB::table('absensis')
            ->join('pegawais', 'absensis.pegawai_id', '=', 'pegawais.id')
            ->select('pegawais.nama', 'pegawais.nip', 'pegawais.jabatan', DB::raw('count(*) as total_telat'))
            ->whereMonth('absensis.tanggal', $bulanIni)
            ->whereYear('absensis.tanggal', $tahunIni)
            ->where('absensis.jam_masuk', '>', '07:30:00') // Asumsi jam baku
            ->groupBy('pegawais.id', 'pegawais.nama', 'pegawais.nip', 'pegawais.jabatan')
            ->orderByDesc('total_telat')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalPegawai', 'totalAnggaran', 'hadirCount', 'telatCount', 'persenHadir',
            'chartLabels', 'chartHadir', 'chartTelat', 'topTelat', 'targetDate'
        ));
    }
}