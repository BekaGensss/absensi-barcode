<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    use HasFactory;

    protected $table = 'ekstrakurikulers';

    protected $fillable = ['nama_ekskul', 'pembina', 'jadwal', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
