<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            if (!Schema::hasColumn('siswa', 'status_siswa')) {
                $table->string('status_siswa', 20)->default('aktif')->after('kelas_id')->index();
            }
            if (!Schema::hasColumn('siswa', 'tahun_lulus')) {
                $table->unsignedSmallInteger('tahun_lulus')->nullable()->after('status_siswa')->index();
            }
            if (!Schema::hasColumn('siswa', 'kelas_terakhir')) {
                $table->string('kelas_terakhir', 80)->nullable()->after('tahun_lulus');
            }
        });
    }

    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            foreach (['status_siswa', 'tahun_lulus', 'kelas_terakhir'] as $col) {
                if (Schema::hasColumn('siswa', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
