<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;
    
    // Opsi 1: Paling Aman & Cepat (Izinkan semua kolom KECUALI id)
    protected $guarded = ['id']; 

    // Relasi balik ke Pegawai
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }
}