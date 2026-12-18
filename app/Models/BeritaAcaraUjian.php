<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeritaAcaraUjian extends Model
{
    use HasFactory;

    protected $fillable = [
        'jadwal_ujian_id',
        'pengawas_id',
        'jumlah_seharusnya',
        'jumlah_hadir',
        'jumlah_tidak_hadir',
        'catatan_kejadian',
        'status',
        'disahkan_pada',
    ];

    protected $casts = [
        'disahkan_pada' => 'datetime',
    ];

    public function jadwal()
    {
        return $this->belongsTo(JadwalUjian::class, 'jadwal_ujian_id');
    }

    public function pengawas()
    {
        return $this->belongsTo(User::class, 'pengawas_id');
    }
}
