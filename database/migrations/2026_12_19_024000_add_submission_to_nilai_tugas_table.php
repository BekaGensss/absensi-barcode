<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nilai_tugas', function (Blueprint $table) {
            $table->text('jawaban_siswa')->nullable()->after('nilai');
            $table->string('file_jawaban')->nullable()->after('jawaban_siswa');
        });
    }

    public function down(): void
    {
        Schema::table('nilai_tugas', function (Blueprint $table) {
            $table->dropColumn(['jawaban_siswa', 'file_jawaban']);
        });
    }
};
