<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelulusan extends Model
{
    use HasFactory;

    protected $table = 'kelulusans';

    protected $fillable = [
        'tahun_ajaran_id',
        'siswa_id',
        'nomor_skl',
        'nilai_rata_rapor',
        'status',
        'tanggal_lulus',
        'catatan',
    ];

    protected $casts = [
        'tanggal_lulus' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }
}
