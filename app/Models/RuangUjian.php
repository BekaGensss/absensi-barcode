<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RuangUjian extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_ruang',
        'nama_ruang',
        'kapasitas',
    ];

    public function jadwals()
    {
        return $this->hasMany(JadwalUjian::class, 'ruang_ujian_id');
    }

    public function pesertas()
    {
        return $this->hasMany(PesertaUjian::class, 'ruang_ujian_id');
    }
}
