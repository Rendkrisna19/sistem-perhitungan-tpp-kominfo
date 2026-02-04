<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $dataPegawai = [
            [
                'nip' => '197210262005011007',
                'nama' => 'AMRIN HIDAYAT, S.Kom, M.AP',
                'jabatan' => 'KEPALA DINAS',
                'kelas_jabatan' => 14, // Sesuaikan nama kolom di DB (kelas_jabatan)
                'tpp_basic' => 6983177, // Sesuaikan nama kolom di DB (tpp_basic)
            ],
            [
                'nip' => '197210142002121003',
                'nama' => 'CANDRA ROMADHANI AMIN, ST, MM',
                'jabatan' => 'SEKRETARIS',
                'kelas_jabatan' => 12,
                'tpp_basic' => 5011475,
            ],
            [
                'nip' => '197109051996021001',
                'nama' => 'AKH. JAMALUDDIN, S.Sos, M.Si',
                'jabatan' => 'KABID IKP',
                'kelas_jabatan' => 11,
                'tpp_basic' => 3874497,
            ],
            [
                'nip' => '197911242010011100',
                'nama' => 'FAHRUS SALEH, ST, MM',
                'jabatan' => 'KEPALA BIDANG APTIKA',
                'kelas_jabatan' => 11,
                'tpp_basic' => 3874497,
            ],
            [
                'nip' => '197501171994021001',
                'nama' => 'ERFIN PERDANA HASIBUAN',
                'jabatan' => 'KEPALA BIDANG SDP',
                'kelas_jabatan' => 11,
                'tpp_basic' => 3874497,
            ],
            [
                'nip' => '197712152005011007',
                'nama' => 'PRAMA ARTA WIRASWASTA, ST',
                'jabatan' => 'ANALIS KEBIJAKAN MUDA',
                'kelas_jabatan' => 9,
                'tpp_basic' => 2931713,
            ],
            [
                'nip' => '198012202005012012',
                'nama' => 'DEWI HAINUNATUL FARAH, SH, M.Si',
                'jabatan' => 'KASUBAG UMUM',
                'kelas_jabatan' => 9,
                'tpp_basic' => 2931713,
            ],
            [
                'nip' => '197012161998031006',
                'nama' => 'MOHAMAD SYAIFUDIN',
                'jabatan' => 'KASUBAG KEU & PROGRAM',
                'kelas_jabatan' => 9,
                'tpp_basic' => 2931713,
            ],
            [
                'nip' => '197409232007011005',
                'nama' => 'HARIS PURNAWAN, S.Sos, M.M',
                'jabatan' => 'PRANATA HUMAS MUDA',
                'kelas_jabatan' => 9,
                'tpp_basic' => 2931713,
            ],
            [
                'nip' => '198212312010011016',
                'nama' => 'MU’AMMAL HAMIDY, S.Kom, MM',
                'jabatan' => 'PRANATA KOMPUTER MUDA',
                'kelas_jabatan' => 9,
                'tpp_basic' => 2931713,
            ],
            [
                'nip' => '197905082011011004',
                'nama' => 'KHAIRONI FIRDIANSYAH, ST, MM',
                'jabatan' => 'ANALIS PENYULUHAN DAN LAYANAN INFORMASI',
                'kelas_jabatan' => 7,
                'tpp_basic' => 2077570,
            ],
            [
                'nip' => '197605282012121002',
                'nama' => 'HASANUDIN, ST',
                'jabatan' => 'PENYUSUN BAHAN INFORMASI DAN PUBLIKASI',
                'kelas_jabatan' => 7,
                'tpp_basic' => 2077570,
            ],
            [
                'nip' => '199506222019032016',
                'nama' => 'MISBAHUD DZURRIYAH, SE',
                'jabatan' => 'PENATA LAPORAN KEUANGAN',
                'kelas_jabatan' => 7,
                'tpp_basic' => 2077570,
            ],
            [
                'nip' => '199101012020121009',
                'nama' => 'BILLY SAPUTRA, S.Kom',
                'jabatan' => 'ANALIS SISTEM INFORMASI',
                'kelas_jabatan' => 7,
                'tpp_basic' => 2077570,
            ],
            [
                'nip' => '197209091996051001',
                'nama' => 'TEGUH SUSANTO, S.Pd, M.Pd',
                'jabatan' => 'PENATA LAYANAN OPERASIONAL',
                'kelas_jabatan' => 7,
                'tpp_basic' => 2077571,
            ],
            [
                'nip' => '198409072011011005',
                'nama' => 'R. MOH. NOR ALAMSYAH A.W., SE',
                'jabatan' => 'PENGELOLA DATA STATISTIK',
                'kelas_jabatan' => 6,
                'tpp_basic' => 1805384,
            ],
            [
                'nip' => '197604082007011008',
                'nama' => 'AKH. MUHAMMAD, S.Sos',
                'jabatan' => 'PENGOLAH DATA',
                'kelas_jabatan' => 6,
                'tpp_basic' => 1805384,
            ],
            [
                'nip' => '197912012008011006',
                'nama' => 'ADI PURNOMO, S.Sos',
                'jabatan' => 'PENGELOLA PEMANFAATAN BARANG MILIK DAERAH',
                'kelas_jabatan' => 6,
                'tpp_basic' => 1805384,
            ],
            [
                'nip' => '198311292010012017',
                'nama' => 'NAILUN NUSROH, S.Ak',
                'jabatan' => 'PENGELOLA PROGRAM DAN KEGIATAN',
                'kelas_jabatan' => 6,
                'tpp_basic' => 1805384,
            ],
            [
                'nip' => '198301172008011004',
                'nama' => 'HANAFI',
                'jabatan' => 'PENGADMINISTRASI UMUM',
                'kelas_jabatan' => 5,
                'tpp_basic' => 1505485,
            ],
            [
                'nip' => '197806082009011003',
                'nama' => 'INDRA IRAWAN',
                'jabatan' => 'PENGADMINISTRASI UMUM',
                'kelas_jabatan' => 5,
                'tpp_basic' => 1505485,
            ],
            [
                'nip' => '198401142014062003',
                'nama' => 'RISKAWATI',
                'jabatan' => 'PENGADMINISTRASI UMUM',
                'kelas_jabatan' => 5,
                'tpp_basic' => 1505485,
            ],
            [
                'nip' => '197503212007011010',
                'nama' => 'MOH. JUNAIDI',
                'jabatan' => 'PENGADMINISTRASI UMUM',
                'kelas_jabatan' => 5,
                'tpp_basic' => 1505485,
            ]
        ];

        foreach ($dataPegawai as $data) {
            DB::table('pegawais')->updateOrInsert(
                ['nip' => $data['nip']], // Cek based on NIP agar tidak duplikat
                [
                    'nama' => $data['nama'],
                    'jabatan' => $data['jabatan'],
                    'kelas_jabatan' => $data['kelas_jabatan'], // Mapping 'kelas' ke kolom 'kelas_jabatan'
                    'tpp_basic' => $data['tpp_basic'], // Mapping 'tpp' ke 'tpp_basic'
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]
            );
        }
    }
}