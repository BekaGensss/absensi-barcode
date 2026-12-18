<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TugasSoal extends Model
{
    use HasFactory;

    protected $fillable = [
        'tugas_id',
        'tipe',
        'pertanyaan',
        'opsi_json',
        'kunci_jawaban',
        'bobot',
    ];

    protected $casts = [
        'opsi_json' => 'array',
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }
}
