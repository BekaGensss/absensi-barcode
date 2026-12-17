<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'aksi', 'deskripsi', 'ip_address'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function record(string $aksi, string $deskripsi): void
    {
        try {
            self::create([
                'user_id' => Auth::id(),
                'aksi' => $aksi,
                'deskripsi' => $deskripsi,
                'ip_address' => request()?->ip(),
            ]);
        } catch (\Throwable $e) {
            // Jangan gagalkan aksi utama jika log gagal
        }
    }
}
