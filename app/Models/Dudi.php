<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dudi extends Model
{
    use HasFactory;

    protected $table = 'dudis';

    protected $fillable = [
        'nama_dudi',
        'bidang_usaha',
        'alamat',
        'kontak',
        'pembimbing_dudi',
        'kuota',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function penempatans()
    {
        return $this->hasMany(PrakerinPenempatan::class, 'dudi_id');
    }
}
