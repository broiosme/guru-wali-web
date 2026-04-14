<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaftarSiswa extends Model
{
    protected $table = 'daftar_siswa';
    protected $primaryKey = 'nis'; // Menentukan NIS sebagai Primary Key
    public $incrementing = false; // Karena NIS biasanya string/bukan auto-increment
    protected $keyType = 'string';
    protected $guarded = [];

    // Relasi ke Jurnal Individu
    public function jurnalIndividu()
    {
        return $this->hasMany(JurnalIndividu::class, 'nis', 'nis');
    }

    // Relasi ke Konsultasi
    public function konsultasi()
    {
        return $this->hasMany(Konsultasi::class, 'nis', 'nis');
    }
}
