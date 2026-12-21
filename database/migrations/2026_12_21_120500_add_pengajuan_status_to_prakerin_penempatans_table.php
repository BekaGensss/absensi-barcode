<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE prakerin_penempatans MODIFY COLUMN status ENUM('pengajuan', 'aktif', 'selesai', 'ditolak', 'dibatalkan') NOT NULL DEFAULT 'aktif'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE prakerin_penempatans MODIFY COLUMN status ENUM('aktif', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'aktif'");
    }
};
