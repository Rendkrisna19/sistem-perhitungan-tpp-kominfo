<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip TPP - {{ $data->pegawai->nama }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Times New Roman', Times, serif; }
        @media print {
            .no-print { display: none; }
            body { background-color: white; -webkit-print-color-adjust: exact; }
            .cetakan { box-shadow: none; border: none; margin: 0; padding: 0; width: 100%; }
        }
        .cetakan {
            width: 210mm;
            min-height: 148mm; 
            background: white;
            margin: 20px auto;
            padding: 30px;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .table-border td, .table-border th { border: 1px solid black; padding: 4px 8px; }
        .table-border { border-collapse: collapse; width: 100%; }
    </style>
</head>
<body class="bg-gray-100 text-black">

    <div class="no-print fixed top-4 right-4 z-50">
        <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded shadow font-sans font-bold">
            Cetak PDF
        </button>
    </div>

    <div class="cetakan">
        <div class="flex items-center border-b-2 border-black pb-4 mb-4">
            <img src="https://upload.wikimedia.org/wikipedia/commons/f/f2/Lambang_Kementerian_Komunikasi_dan_Informatika_Republik_Indonesia.png" alt="Logo" class="h-16 w-auto mr-4">
            <div class="text-center flex-1">
                <h2 class="text-lg font-bold uppercase">Pemerintah Kota Medan</h2>
                <h1 class="text-xl font-bold uppercase">Dinas Komunikasi dan Informatika</h1>
                <p class="text-xs">Jl. Sidorukun, Pulo Brayan Darat II, Kota Medan, Sumatera Utara</p>
            </div>
        </div>

        <div class="text-center mb-4">
            <h3 class="text-lg font-bold underline">SLIP TAMBAHAN PENGHASILAN PEGAWAI (TPP)</h3>
            <p class="text-sm">Periode: {{ date('F Y', mktime(0, 0, 0, $data->bulan, 10)) }}</p>
        </div>

        <table class="w-full text-sm mb-4">
            <tr>
                <td class="w-32 font-bold">Nama</td>
                <td>: {{ $data->pegawai->nama }}</td>
                <td class="w-32 font-bold">Jabatan</td>
                <td>: {{ $data->pegawai->jabatan }}</td>
            </tr>
            <tr>
                <td class="font-bold">NIP</td>
                <td>: {{ $data->pegawai->nip }}</td>
                <td class="font-bold">Kelas Jabatan</td>
                <td>: {{ $data->pegawai->kelas_jabatan }}</td>
            </tr>
        </table>

        <table class="table-border text-sm mb-4">
            <thead class="bg-gray-200">
                <tr>
                    <th class="text-center w-1/2">PENERIMAAN</th>
                    <th class="text-center w-1/2">POTONGAN</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="align-top">
                        <div class="mb-3">
                            <div class="flex justify-between font-bold text-blue-800">
                                <span>A. TPP KINERJA (60%)</span>
                                <span>Rp {{ number_format($data->tpp_kinerja_60, 0, ',', '.') }}</span>
                            </div>
                            <div class="text-xs text-gray-600 pl-4">
                                Nilai Capaian SKP: <b>{{ $data->nilai_kinerja_skp }}%</b><br>
                                <em>(Maksimal: Rp {{ number_format($data->tpp_basic * 0.60, 0, ',', '.') }})</em>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="flex justify-between font-bold text-blue-800">
                                <span>B. TPP DISIPLIN (40%)</span>
                                <span>Rp {{ number_format($data->tpp_disiplin_40, 0, ',', '.') }}</span>
                            </div>
                            <div class="text-xs text-gray-600 pl-4">
                                <em>(Maksimal: Rp {{ number_format($data->tpp_basic * 0.40, 0, ',', '.') }})</em>
                            </div>
                        </div>

                        <div class="border-t border-black mt-2 pt-1 flex justify-between font-bold">
                            <span>TOTAL KOTOR (A+B)</span>
                            <span>Rp {{ number_format($data->tpp_diterima, 0, ',', '.') }}</span>
                        </div>
                    </td>

                    <td class="align-top bg-red-50/30">
                        <div class="mb-2">
                            <span class="font-bold underline">1. Potongan Disiplin:</span>
                            <ul class="text-xs list-disc pl-5 mt-1">
                                <li class="flex justify-between">
                                    <span>Terlambat ({{ $data->potongan_terlambat_persen }}%)</span>
                                </li>
                                <li class="flex justify-between">
                                    <span>Pulang Cepat ({{ $data->potongan_pulang_cepat_persen }}%)</span>
                                </li>
                                <li class="flex justify-between">
                                    <span>Alpha/Mangkir ({{ $data->potongan_alpha_persen }}%)</span>
                                </li>
                                <li class="flex justify-between">
                                    <span>Hukuman Disiplin ({{ $data->hukuman_disiplin_persen }}%)</span>
                                </li>
                            </ul>
                            <div class="flex justify-between font-bold text-red-700 text-xs mt-1 border-t border-gray-300 pt-1">
                                <span>Jml Potongan Absensi</span>
                                <span>Rp {{ number_format($data->total_potongan_rupiah, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="mb-2">
                            <span class="font-bold underline">2. Potongan Wajib:</span>
                            <div class="flex justify-between text-xs mt-1">
                                <span>BPJS (1%)</span>
                                <span>Rp {{ number_format($data->bpjs_1_persen, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span>PPh 21</span>
                                <span>Rp {{ number_format($data->pph_21, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="border-t border-black mt-2 pt-1 flex justify-between font-bold text-red-700">
                            <span>TOTAL POTONGAN</span>
                            <span>Rp {{ number_format($data->total_potongan_rupiah + $data->bpjs_1_persen + $data->pph_21, 0, ',', '.') }}</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="border-2 border-black p-3 flex justify-between items-center bg-gray-50">
            <span class="font-bold text-lg uppercase">Total Diterima (Bersih)</span>
            <span class="font-bold text-2xl">Rp {{ number_format($data->total_bersih, 0, ',', '.') }}</span>
        </div>
        <div class="text-xs italic mt-1 text-gray-500">
            Terbilang: # {{ Terbilang($data->total_bersih) }} Rupiah #
        </div>

        <div class="flex justify-end mt-8">
            <div class="text-center w-64">
                <p>Medan, {{ date('d F Y') }}</p>
                <p>Bendahara Pengeluaran,</p>
                <br><br><br>
                <p class="font-bold underline">NAMA BENDAHARA</p>
                <p>NIP. ...........................</p>
            </div>
        </div>
    </div>
</body>
</html>

@php
function Terbilang($x) {
  $abil = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
  if ($x < 12) return " " . $abil[$x];
  elseif ($x < 20) return Terbilang($x - 10) . " Belas";
  elseif ($x < 100) return Terbilang($x / 10) . " Puluh" . Terbilang($x % 10);
  elseif ($x < 200) return " Seratus" . Terbilang($x - 100);
  elseif ($x < 1000) return Terbilang($x / 100) . " Ratus" . Terbilang($x % 100);
  elseif ($x < 2000) return " Seribu" . Terbilang($x - 1000);
  elseif ($x < 1000000) return Terbilang($x / 1000) . " Ribu" . Terbilang($x % 1000);
  elseif ($x < 1000000000) return Terbilang($x / 1000000) . " Juta" . Terbilang($x % 1000000);
}
@endphp