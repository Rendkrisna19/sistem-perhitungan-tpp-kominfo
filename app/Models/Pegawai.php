<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;
    
    protected $table = 'pegawais';
    protected $guarded = ['id']; // Semua kolom bisa diisi kecuali ID

    // Relasi ke Absensi
    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }
}