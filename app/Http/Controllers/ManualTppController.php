<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\TppReport;
use Carbon\Carbon;

class ManualTppController extends Controller
{
   
    public function indexDisiplin(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        $this->generateEmptyReports($bulan, $tahun);
        $laporan = TppReport::with('pegawai')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get();
        return view('manual.disiplin', compact('laporan', 'bulan', 'tahun'));
    }
    public function updateDisiplin(Request $request, $id)
    {
        $report = TppReport::with('pegawai')->findOrFail($id);        $p_terlambat = $request->input('potongan_terlambat_persen', 0);
        $p_pulang_cepat = $request->input('potongan_pulang_cepat_persen', 0);
        $p_alpha = $request->input('potongan_alpha_persen', 0);
        $p_hukuman = $request->input('hukuman_disiplin_persen', 0);
        $totalPersenPotongan = $p_terlambat + $p_pulang_cepat + $p_alpha + $p_hukuman;
        if($totalPersenPotongan > 100) $totalPersenPotongan = 100;
        $tppDisiplin40 = $report->pegawai->tpp_basic * 0.40;
        $rupiahPotongan = ($totalPersenPotongan / 100) * $tppDisiplin40;
        $report->update([
            'potongan_terlambat_persen' => $p_terlambat,
            'potongan_pulang_cepat_persen' => $p_pulang_cepat,
            'potongan_alpha_persen' => $p_alpha,
            'hukuman_disiplin_persen' => $p_hukuman,
            'total_potongan_rupiah' => $rupiahPotongan,
            'tpp_disiplin_40' => $tppDisiplin40, 
            'tpp_basic' => $report->pegawai->tpp_basic
        ]);

        $this->hitungFinal($report);

        return back()->with('success', 'Data Disiplin Berhasil Diupdate');
    }

   
    public function indexKinerja(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        
        $this->generateEmptyReports($bulan, $tahun); 
        $laporan = TppReport::with('pegawai')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get();

        return view('manual.kinerja', compact('laporan', 'bulan', 'tahun'));
    }
    public function updateKinerja(Request $request, $id)
    {
        $report = TppReport::with('pegawai')->findOrFail($id);

        // 1. Ambil Inputan Nilai SKP (0 - 100)
        $nilaiSKP = $request->input('nilai_kinerja_skp', 0);

        // Validasi: Maksimal 100, Minimal 0
        if($nilaiSKP > 100) $nilaiSKP = 100;
        if($nilaiSKP < 0) $nilaiSKP = 0;

        // 2. Hitung Pagu Maksimal Kinerja (60% dari Basic)
        // Kita hitung ulang dari master pegawai untuk memastikan data terbaru
        $tppBasic = $report->pegawai->tpp_basic; 
        $paguKinerja60 = $tppBasic * 0.60;

        // 3. Hitung Rupiah yang Didapat (Realisasi)
        // Rumus: (Nilai SKP / 100) * Pagu 60%
        $rupiahKinerja = ($nilaiSKP / 100) * $paguKinerja60;

        // 4. Simpan ke Database
        $report->update([
            'nilai_kinerja_skp' => $nilaiSKP,     // Simpan Skor (Misal: 95)
            'tpp_kinerja_60' => $rupiahKinerja,   // Simpan Rupiah (Misal: Rp 1.800.000)
            'tpp_basic' => $tppBasic              // Update basic jaga-jaga ada perubahan master
        ]);

        // 5. Trigger Hitung Ulang Total Bersih (Pajak, BPJS, dll)
        $this->hitungFinal($report);

        return back()->with('success', 'Nilai Kinerja berhasil disimpan. Saldo otomatis terupdate.');
    }

 
    public function indexFinal(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        
        $laporan = TppReport::with('pegawai')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get();

        return view('manual.final', compact('laporan', 'bulan', 'tahun'));
    }

    private function generateEmptyReports($bulan, $tahun) {
        $pegawais = Pegawai::all();
        foreach($pegawais as $p) {
            TppReport::firstOrCreate(
                ['pegawai_id' => $p->id, 'bulan' => $bulan, 'tahun' => $tahun],
                [
                    'tpp_basic' => $p->tpp_basic,
                    'tpp_kinerja_60' => $p->tpp_basic * 0.60,
                    'tpp_disiplin_40' => $p->tpp_basic * 0.40,
                    'total_potongan_rupiah' => 0,
                    'tpp_diterima' => 0, 
                ]
            );
        }
    }

    private function hitungFinal($report) {
        $tppDisiplinBersih = $report->tpp_disiplin_40 - $report->total_potongan_rupiah;
        $tppKinerjaBersih = $report->tpp_kinerja_60;
        $totalKotor = $tppDisiplinBersih + $tppKinerjaBersih;
        $bpjs = $report->tpp_basic * 0.01; 
        $pph = 0; 
        $totalBersih = $totalKotor - $bpjs - $pph;
        $report->update([
            'tpp_diterima' => $totalKotor, 
            'bpjs_1_persen' => $bpjs,
            'pph_21' => $pph,
            'total_bersih' => $totalBersih
        ]);
    }
}