<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\Absensi;
use App\Models\TppReport;
use App\Models\Config; // <--- PENTING: Tambahkan Model Config ini
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class TppController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $laporan = TppReport::with('pegawai')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get();

        return view('tpp.index', compact('laporan', 'bulan', 'tahun'));
    }

    public function store(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        // ============================================
        // SETTING JAM BAKU (DINAMIS DARI DATABASE)
        // ============================================
        // Ambil data dari tabel configs. Jika kosong, pakai default.
        $dbJamMasuk = Config::where('key_name', 'jam_masuk_baku')->value('value') ?? '07:30:00';
        $dbJamPulang = Config::where('key_name', 'jam_pulang_baku')->value('value') ?? '16:00:00';

        try {
            // Ubah string dari database menjadi objek Carbon agar bisa dibandingkan
            $batasMasuk = Carbon::createFromTimeString($dbJamMasuk);
            $batasPulang = Carbon::createFromTimeString($dbJamPulang);
        } catch (\Exception $e) {
            return back()->with('error', 'Format Jam di menu Setting Salah. Silakan perbaiki dulu.');
        }
        // ============================================

        $pegawais = Pegawai::all();
        $countProcessed = 0;

        foreach ($pegawais as $pegawai) {
            
            // 1. DATA DASAR
            $tppBasic = $pegawai->tpp_basic;
            $tppKinerja60 = $tppBasic * 0.60;
            $tppDisiplin40 = $tppBasic * 0.40; 

            $totalPersenPotongan = 0;
            
            // Ambil Absensi
            $absensis = Absensi::where('pegawai_id', $pegawai->id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->get();

            // Jika tidak ada data absensi, bisa dianggap Alpha semua atau skip
            // Di sini kita loop data yang ada saja
            foreach ($absensis as $absen) {
                
                // --- LOGIKA 1: CEK KETERLAMBATAN ---
                if (!empty($absen->jam_masuk)) {
                    // Gunakan Helper Parse Aman
                    $jamMasukPegawai = $this->parseJamAman($absen->jam_masuk);
                    
                    if ($jamMasukPegawai) {
                        // Cek apakah Jam Masuk > Batas Masuk (Dari Database)
                        if ($jamMasukPegawai->gt($batasMasuk)) {
                            $menitTelat = $batasMasuk->diffInMinutes($jamMasukPegawai);
                            
                            // Terapkan Potongan Sesuai Aturan
                            if ($menitTelat > 0 && $menitTelat <= 30) $totalPersenPotongan += 0.5;
                            elseif ($menitTelat <= 60) $totalPersenPotongan += 1;
                            elseif ($menitTelat <= 90) $totalPersenPotongan += 1.25;
                            else $totalPersenPotongan += 1.5;
                        }
                    }
                } else {
                    // Tidak Absen Masuk = Alpha Harian (3%)
                    $totalPersenPotongan += 3;
                }

                // --- LOGIKA 2: CEK PULANG CEPAT ---
                if (!empty($absen->jam_pulang)) {
                    $jamPulangPegawai = $this->parseJamAman($absen->jam_pulang);
                    
                    if ($jamPulangPegawai) {
                        // Cek apakah Jam Pulang < Batas Pulang (Dari Database)
                        if ($jamPulangPegawai->lt($batasPulang)) {
                            $menitCepat = $batasPulang->diffInMinutes($jamPulangPegawai);
                            
                            if ($menitCepat > 0 && $menitCepat <= 30) $totalPersenPotongan += 0.5;
                            elseif ($menitCepat <= 60) $totalPersenPotongan += 1;
                            elseif ($menitCepat <= 90) $totalPersenPotongan += 1.25;
                            else $totalPersenPotongan += 1.55;
                        }
                    }
                }
            }

            // Batas Maksimal Potongan 100%
            if ($totalPersenPotongan > 100) $totalPersenPotongan = 100;

            // Hitung Rupiah
            $rupiahPotongan = ($totalPersenPotongan / 100) * $tppDisiplin40;
            $totalTerima = $tppKinerja60 + ($tppDisiplin40 - $rupiahPotongan);

            // Simpan Laporan
            try {
                TppReport::updateOrCreate(
                    [
                        'pegawai_id' => $pegawai->id,
                        'bulan' => $bulan,
                        'tahun' => $tahun,
                    ],
                    [
                        'tpp_basic' => $tppBasic,
                        'tpp_kinerja_60' => $tppKinerja60,
                        'tpp_disiplin_40' => $tppDisiplin40,
                        'total_potongan_rupiah' => $rupiahPotongan,
                        'tpp_diterima' => $totalTerima,
                        'status' => 'Final'
                    ]
                );
                $countProcessed++;
            } catch (\Exception $e) {
                // Skip jika ada error simpan, lanjut ke pegawai berikutnya
                continue;
            }
        }

        return redirect()->back()->with('success', "Perhitungan Selesai! {$countProcessed} Pegawai telah diproses.");
    }

    /**
     * Helper Sakti untuk membaca jam format apapun agar Carbon tidak Error
     */
    private function parseJamAman($jamString)
    {
        try {
            if (empty($jamString) || $jamString == '-') return null;
            
            // Coba Format Standar H:i:s (07:30:00)
            return Carbon::createFromFormat('H:i:s', $jamString);

        } catch (\Exception $e) {
            try {
                // Jika gagal, coba format H:i (07:30) - tanpa detik
                return Carbon::createFromFormat('H:i', $jamString);
            } catch (\Exception $ex) {
                // Jika gagal juga, coba parse otomatis Carbon (Best Effort)
                try {
                    return Carbon::parse($jamString);
                } catch (\Exception $finalEx) {
                    // Menyerah, return null (data jam dianggap rusak/kosong)
                    return null;
                }
            }
        }
    }
}