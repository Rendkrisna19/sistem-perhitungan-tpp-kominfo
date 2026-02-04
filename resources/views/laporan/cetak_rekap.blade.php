<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap TPP - {{ $bulan }}-{{ $tahun }}</title>
    <style>
        body { font-family: sans-serif; font-size: 10pt; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid black; padding: 5px; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        @media print {
            @page { size: landscape; }
        }
    </style>
</head>
<body onload="window.print()">

    <h2 class="text-center" style="margin-bottom: 5px;">REKAPITULASI TAMBAHAN PENGHASILAN PEGAWAI (TPP)</h2>
    <h3 class="text-center" style="margin-top: 0;">DINAS KOMUNIKASI DAN INFORMATIKA - PERIODE {{ $bulan }}/{{ $tahun }}</h3>

    <table>
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Nama Pegawai / NIP</th>
                <th rowspan="2">Jabatan</th>
                <th rowspan="2">TPP Dasar</th>
                <th colspan="2">Rincian</th>
                <th rowspan="2">Potongan<br>Absensi</th>
                <th rowspan="2">Total Diterima</th>
                <th rowspan="2">Tanda Tangan</th>
            </tr>
            <tr>
                <th>Kinerja (60%)</th>
                <th>Disiplin (40%)</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; $totalUang = 0; @endphp
            @foreach($laporan as $data)
            <tr>
                <td class="text-center">{{ $no++ }}</td>
                <td>
                    <b>{{ $data->pegawai->nama }}</b><br>
                    {{ $data->pegawai->nip }}
                </td>
                <td>{{ $data->pegawai->jabatan }}</td>
                <td class="text-right">{{ number_format($data->tpp_basic, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($data->tpp_kinerja_60, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($data->tpp_disiplin_40, 0, ',', '.') }}</td>
                <td class="text-right" style="color: red;">{{ number_format($data->total_potongan_rupiah, 0, ',', '.') }}</td>
                <td class="text-right" style="font-weight: bold;">{{ number_format($data->tpp_diterima, 0, ',', '.') }}</td>
                <td></td>
            </tr>
            @php $totalUang += $data->tpp_diterima; @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="text-right" style="font-weight: bold;">TOTAL PENGELUARAN</td>
                <td class="text-right" style="font-weight: bold;">{{ number_format($totalUang, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <br><br>
    <div style="width: 100%; text-align: right;">
        <div style="display: inline-block; width: 250px; text-align: center;">
            <p>Medan, {{ date('d F Y') }}</p>
            <p>Kepala Dinas,</p>
            <br><br><br>
            <p style="font-weight: bold; text-decoration: underline;">AMRIN HIDAYAT, S.Kom, M.AP</p>
            <p>NIP. 197210262005011007</p>
        </div>
    </div>

</body>
</html>