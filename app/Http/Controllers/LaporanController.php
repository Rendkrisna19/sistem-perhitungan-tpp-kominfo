<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TppReport;
use Carbon\Carbon;

class LaporanController extends Controller
{
    // Halaman List Cetak Slip
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $laporan = TppReport::with('pegawai')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get();

        return view('laporan.index', compact('laporan', 'bulan', 'tahun'));
    }

    // CETAK SLIP (SINKRON DENGAN INPUT MANUAL)
    public function cetakSlip($id)
    {
        $data = TppReport::with('pegawai')->findOrFail($id);
        
        // Kirim data langsung ke View
        // Perhitungan sudah dilakukan di ManualTppController, jadi di sini tinggal tampilkan
        return view('laporan.slip', compact('data'));
    }

    // CETAK REKAP BESAR (PDF LANDSCAPE)
    public function cetakRekap(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $laporan = TppReport::with('pegawai')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get();

        return view('laporan.cetak_rekap', compact('laporan', 'bulan', 'tahun'));
    }
}