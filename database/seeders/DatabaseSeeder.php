<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,    // 1. Buat User dulu
            PegawaiSeeder::class, // 2. Buat Data Pegawai
        ]);
    }
}