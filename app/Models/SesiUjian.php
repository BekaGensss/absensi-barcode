<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SesiUjian extends Model
{
    use HasFactory;

    protected $fillable = [
        'jadwal_ujian_id',
        'peserta_ujian_id',
        'waktu_mulai',
        'waktu_selesai',
        'tab_switch_count',
        'nilai_pg',
        'nilai_esai',
        'nilai_akhir',
        'status',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function jadwal()
    {
        return $this->belongsTo(JadwalUjian::class, 'jadwal_ujian_id');
    }

    public function peserta()
    {
        return $this->belongsTo(PesertaUjian::class, 'peserta_ujian_id');
    }

    public function jawabans()
    {
        return $this->hasMany(JawabanSiswa::class, 'sesi_ujian_id');
    }
}
