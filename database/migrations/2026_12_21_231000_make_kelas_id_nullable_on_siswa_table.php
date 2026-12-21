<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE `siswa` MODIFY `kelas_id` BIGINT UNSIGNED NULL');
    }

    public function down(): void
    {
        // Keep nullable to avoid breaking archived alumni records
    }
};
