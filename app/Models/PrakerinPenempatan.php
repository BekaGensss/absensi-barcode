<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrakerinPenempatan extends Model
{
    use HasFactory;

    protected $table = 'prakerin_penempatans';

    protected $fillable = [
        'siswa_id',
        'dudi_id',
        'pembimbing_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function dudi()
    {
        return $this->belongsTo(Dudi::class, 'dudi_id');
    }

    public function pembimbing()
    {
        return $this->belongsTo(User::class, 'pembimbing_id');
    }

    public function jurnals()
    {
        return $this->hasMany(PrakerinJurnal::class, 'penempatan_id')->orderByDesc('tanggal');
    }

    public function nilai()
    {
        return $this->hasOne(PrakerinNilai::class, 'penempatan_id');
    }
}
