<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    protected $table = 'konsultasi';
    protected $guarded = [];

    // Relasi balik ke Siswa
    public function siswa()
    {
        return $this->belongsTo(DaftarSiswa::class, 'nis', 'nis');
    }
}
