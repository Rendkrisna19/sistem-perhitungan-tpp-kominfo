<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Pegawai;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
// Panggil Library Date Excel yang ASLI agar akurat
use PhpOffice\PhpSpreadsheet\Shared\Date; 

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        $cari  = $request->input('cari');

        $query = Absensi::with('pegawai')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun);

        if ($cari) {
            $query->whereHas('pegawai', function($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%");
            });
        }

        $dataAbsensi = $query->orderBy('tanggal', 'desc')
                             ->orderBy('jam_masuk', 'asc')
                             ->paginate(50);

        return view('absensi.index', compact('dataAbsensi', 'bulan', 'tahun'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_absensi' => 'required|mimes:xlsx,xls,csv',
            'bulan_upload' => 'required',
            'tahun_upload' => 'required',
        ]);

        try {
            $file = $request->file('file_absensi');
            $bulanTarget = $request->input('bulan_upload');
            $tahunTarget = $request->input('tahun_upload');

            $arrayData = Excel::toArray([], $file);
            if (empty($arrayData)) return back()->with('error', 'File Excel kosong.');

            $sheet1 = $arrayData[0];
            $currentPegawaiId = null;
            $countSukses = 0;
            $countUpdate = 0;

            for ($i = 3; $i < count($sheet1); $i++) {
                $row = $sheet1[$i];
                $nipRaw = $row[1] ?? null;

                // --- DATA MASUK ---
                if (!empty($nipRaw)) {
                    $nipClean = preg_replace('/[^0-9]/', '', $nipRaw);
                    $pegawai = Pegawai::where('nip', $nipClean)->first();

                    if ($pegawai) {
                        $currentPegawaiId = $pegawai->id;

                        for ($tgl = 1; $tgl <= 31; $tgl++) {
                            $colIndex = 3 + $tgl;
                            if (isset($row[$colIndex])) {
                                // PAKAI FUNGSI BARU YG LEBIH CANGGIH
                                $jamMasuk = $this->convertExcelTime($row[$colIndex]);

                                if ($jamMasuk) {
                                    try {
                                        $tanggalFull = Carbon::createFromDate($tahunTarget, $bulanTarget, $tgl)->format('Y-m-d');
                                        Absensi::updateOrCreate(
                                            ['pegawai_id' => $currentPegawaiId, 'tanggal' => $tanggalFull],
                                            ['jam_masuk' => $jamMasuk, 'status_kehadiran' => 'Hadir']
                                        );
                                        $countSukses++;
                                    } catch (\Exception $e) { continue; }
                                }
                            }
                        }
                    } else {
                        $currentPegawaiId = null;
                    }
                } 
                // --- DATA PULANG ---
                elseif (empty($nipRaw) && $currentPegawaiId != null) {
                    for ($tgl = 1; $tgl <= 31; $tgl++) {
                        $colIndex = 3 + $tgl;
                        if (isset($row[$colIndex])) {
                            $jamPulang = $this->convertExcelTime($row[$colIndex]); // PAKAI FUNGSI BARU

                            if ($jamPulang) {
                                try {
                                    $tanggalFull = Carbon::createFromDate($tahunTarget, $bulanTarget, $tgl)->format('Y-m-d');
                                    Absensi::where('pegawai_id', $currentPegawaiId)
                                        ->where('tanggal', $tanggalFull)
                                        ->update(['jam_pulang' => $jamPulang]);
                                    $countUpdate++;
                                } catch (\Exception $e) { continue; }
                            }
                        }
                    }
                    $currentPegawaiId = null;
                }
            }

            return back()->with('success', "Sukses! {$countSukses} Data Masuk & {$countUpdate} Data Pulang (WIB).");

        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    // --- FUNGSI BARU: KONVERSI JAM YANG PASTI AKURAT ---
    private function convertExcelTime($value)
    {
        if (empty($value) || $value == '-') return null;

        try {
            // 1. Jika formatnya String (Contoh: "07:30:00")
            if (is_string($value) && str_contains($value, ':')) {
                $parts = explode(':', $value);
                if ((int)$parts[0] > 23) return null; // Filter Total Jam (misal 216:00)
                return date('H:i:s', strtotime($value));
            }

            // 2. Jika formatnya Desimal Excel (Contoh: 0.3125)
            // KITA PAKAI LIBRARY BAWAAN 'Date::excelToDateTimeObject' BIAR GAK MELESET
            if (is_numeric($value)) {
                if ($value >= 1) return null; // Abaikan jika lebih dari 24 jam (Totalan)
                
                // Ini Magic-nya: Konversi serial excel langsung ke objek Waktu PHP
                return Date::excelToDateTimeObject($value)->format('H:i:s');
            }
        } catch (\Exception $e) {
            return null;
        }
        return null;
    }

     // --- HELPER DOWNLOAD TEMPLATE (Sesuai Request Sebelumnya) ---
    public function downloadTemplate()
    {
        $filename = "template_absensi_kominfo.csv";
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];
        
        $columns = ['No', 'NIP', 'Nama Pegawai', 'Jabatan', 'Tgl 1', 'Tgl 2', 'Tgl 3', 'Dst...'];

        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns); // Header Row 1
            fputcsv($file, ['1', '2', '3', '4', '1', '2', '3']); // Header Row 2 (Angka Tanggal)
            fputcsv($file, ['', '', '', '', '', '', '']); // Header Row 3 (Kosong)
            
            // Contoh Isi Baris Masuk
            fputcsv($file, ['1', '197210262005011007', 'AMRIN HIDAYAT', 'KADIS', '07:30:00', '07:35:00']);
            // Contoh Isi Baris Pulang (NIP Kosong)
            fputcsv($file, ['', '', '', '', '16:00:00', '16:15:00']);
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}