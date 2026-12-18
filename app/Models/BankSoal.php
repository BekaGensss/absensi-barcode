<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankSoal extends Model
{
    use HasFactory;

    protected $fillable = [
        'jadwal_ujian_id',
        'tipe',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'opsi_e',
        'opsi_json',
        'kunci_jawaban',
        'bobot',
    ];

    protected $casts = [
        'opsi_json' => 'array',
    ];

    public function jadwal()
    {
        return $this->belongsTo(JadwalUjian::class, 'jadwal_ujian_id');
    }

    /**
     * Mengembalikan daftar opsi pilihan ganda secara dinamis (A, B, C, D, E, F, ...).
     */
    public function opsiList(): array
    {
        if (is_array($this->opsi_json) && count($this->opsi_json) > 0) {
            return $this->opsi_json;
        }

        $list = [];
        foreach (['A' => 'opsi_a', 'B' => 'opsi_b', 'C' => 'opsi_c', 'D' => 'opsi_d', 'E' => 'opsi_e'] as $lbl => $col) {
            if (!empty($this->{$col})) {
                $list[$lbl] = $this->{$col};
            }
        }
        return $list;
    }
}
