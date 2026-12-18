<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbsensiUjian extends Model
{
    use HasFactory;

    protected $fillable = [
        'jadwal_ujian_id',
        'peserta_ujian_id',
        'status',
        'waktu_scan',
        'keterangan',
    ];

    protected $casts = [
        'waktu_scan' => 'datetime',
    ];

    public function jadwal()
    {
        return $this->belongsTo(JadwalUjian::class, 'jadwal_ujian_id');
    }

    public function peserta()
    {
        return $this->belongsTo(PesertaUjian::class, 'peserta_ujian_id');
    }
}
