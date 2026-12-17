<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            if (!Schema::hasColumn('absensi', 'waktu_pulang')) {
                $table->timestamp('waktu_pulang')->nullable()->after('waktu_absen');
            }
            if (!Schema::hasColumn('absensi', 'keterangan')) {
                $table->string('keterangan')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            if (Schema::hasColumn('absensi', 'waktu_pulang')) {
                $table->dropColumn('waktu_pulang');
            }
            if (Schema::hasColumn('absensi', 'keterangan')) {
                $table->dropColumn('keterangan');
            }
        });
    }
};
