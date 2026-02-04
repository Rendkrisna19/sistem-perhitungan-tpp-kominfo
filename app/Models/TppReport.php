<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TppReport extends Model
{
    use HasFactory;
    
    // PENTING: Izinkan semua kolom diisi (kecuali ID)
    protected $guarded = ['id'];

    // Relasi ke Pegawai
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }
}