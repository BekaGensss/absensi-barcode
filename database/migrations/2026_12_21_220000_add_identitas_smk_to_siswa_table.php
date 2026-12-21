<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            if (!Schema::hasColumn('siswa', 'nis')) {
                $table->string('nis', 30)->nullable()->after('nisn');
            }
            if (!Schema::hasColumn('siswa', 'tempat_lahir')) {
                $table->string('tempat_lahir', 100)->nullable()->after('nama_siswa');
            }
            if (!Schema::hasColumn('siswa', 'tanggal_lahir')) {
                $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            }
            if (!Schema::hasColumn('siswa', 'nama_orang_tua')) {
                $table->string('nama_orang_tua', 120)->nullable()->after('tanggal_lahir');
            }
            if (!Schema::hasColumn('siswa', 'program_keahlian')) {
                $table->string('program_keahlian', 150)->nullable()->after('kelas_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            foreach (['nis', 'tempat_lahir', 'tanggal_lahir', 'nama_orang_tua', 'program_keahlian'] as $col) {
                if (Schema::hasColumn('siswa', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
