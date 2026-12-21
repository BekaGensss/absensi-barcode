<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrakerinJurnal extends Model
{
    use HasFactory;

    protected $table = 'prakerin_jurnals';

    protected $fillable = [
        'penempatan_id',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'kegiatan',
        'foto',
        'status_verifikasi',
        'catatan_pembimbing',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function penempatan()
    {
        return $this->belongsTo(PrakerinPenempatan::class, 'penempatan_id');
    }
}
