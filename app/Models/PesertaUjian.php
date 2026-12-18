<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesertaUjian extends Model
{
    use HasFactory;

    protected $fillable = [
        'periode_ujian_id',
        'siswa_id',
        'ruang_ujian_id',
        'nomor_peserta',
        'nomor_kursi',
        'is_eligible',
        'catatan_kelayakan',
    ];

    protected $casts = [
        'is_eligible' => 'boolean',
    ];

    public function periode()
    {
        return $this->belongsTo(PeriodeUjian::class, 'periode_ujian_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function ruang()
    {
        return $this->belongsTo(RuangUjian::class, 'ruang_ujian_id');
    }

    public function sesis()
    {
        return $this->hasMany(SesiUjian::class, 'peserta_ujian_id');
    }
}
