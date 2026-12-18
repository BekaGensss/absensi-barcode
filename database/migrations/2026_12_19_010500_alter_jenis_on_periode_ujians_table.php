<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE periode_ujians MODIFY jenis VARCHAR(50) NOT NULL DEFAULT 'UTS'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE periode_ujians MODIFY jenis ENUM('UTS', 'UAS') NOT NULL DEFAULT 'UTS'");
    }
};
