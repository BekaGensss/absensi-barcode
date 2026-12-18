<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalUjian extends Model
{
    use HasFactory;

    protected $fillable = [
        'periode_ujian_id',
        'kelas_id',
        'mata_pelajaran_id',
        'ruang_ujian_id',
        'pengawas_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'durasi_menit',
        'token_ujian',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function periode()
    {
        return $this->belongsTo(PeriodeUjian::class, 'periode_ujian_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function ruang()
    {
        return $this->belongsTo(RuangUjian::class, 'ruang_ujian_id');
    }

    public function pengawas()
    {
        return $this->belongsTo(User::class, 'pengawas_id');
    }

    public function soals()
    {
        return $this->hasMany(BankSoal::class, 'jadwal_ujian_id');
    }

    public function absensis()
    {
        return $this->hasMany(AbsensiUjian::class, 'jadwal_ujian_id');
    }

    public function beritaAcara()
    {
        return $this->hasOne(BeritaAcaraUjian::class, 'jadwal_ujian_id');
    }

    public function sesis()
    {
        return $this->hasMany(SesiUjian::class, 'jadwal_ujian_id');
    }
}
