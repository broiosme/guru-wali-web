<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JurnalIndividu extends Model
{
    protected $table = 'jurnal_pendampingan_individu';
    protected $guarded = [];

    // Relasi balik ke Siswa
    public function siswa()
    {
        return $this->belongsTo(DaftarSiswa::class, 'nis', 'nis');
    }
}
