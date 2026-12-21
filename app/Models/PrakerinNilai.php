<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrakerinNilai extends Model
{
    use HasFactory;

    protected $table = 'prakerin_nilais';

    protected $fillable = [
        'penempatan_id',
        'nilai_sikap',
        'nilai_kompetensi',
        'nilai_laporan',
        'nilai_akhir',
        'predikat',
        'catatan',
        'nomor_sertifikat',
        'tanggal_sertifikat',
    ];

    protected $casts = [
        'tanggal_sertifikat' => 'date',
    ];

    public function penempatan()
    {
        return $this->belongsTo(PrakerinPenempatan::class, 'penempatan_id');
    }
}
