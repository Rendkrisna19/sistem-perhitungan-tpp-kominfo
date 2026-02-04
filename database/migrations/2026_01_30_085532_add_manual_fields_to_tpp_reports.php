<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('tpp_reports', function (Blueprint $table) {
        // Kolom Input Manual Disiplin
        $table->decimal('potongan_terlambat_persen', 5, 2)->default(0); // Input manual %
        $table->decimal('potongan_pulang_cepat_persen', 5, 2)->default(0); // Input manual %
        $table->decimal('potongan_alpha_persen', 5, 2)->default(0); // Input manual %
        $table->decimal('hukuman_disiplin_persen', 5, 2)->default(0); // Input manual %
        
        // Kolom Input Manual Kinerja
        $table->decimal('nilai_kinerja_skp', 5, 2)->default(100); // Misal nilai 90, 85, dll
        
        // Kolom Potongan Akhir
        $table->decimal('bpjs_1_persen', 15, 2)->default(0);
        $table->decimal('pph_21', 15, 2)->default(0);
        
        // Kolom Total Bersih
        $table->decimal('total_bersih', 15, 2)->default(0);
    });
}

public function down()
{
    Schema::table('tpp_reports', function (Blueprint $table) {
        $table->dropColumn([
            'potongan_terlambat_persen', 
            'potongan_pulang_cepat_persen', 
            'potongan_alpha_persen', 
            'hukuman_disiplin_persen',
            'nilai_kinerja_skp',
            'bpjs_1_persen',
            'pph_21',
            'total_bersih'
        ]);
    });
}
};
