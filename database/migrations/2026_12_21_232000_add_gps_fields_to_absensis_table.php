<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            if (!Schema::hasColumn('absensi', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('keterangan');
            }
            if (!Schema::hasColumn('absensi', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
            if (!Schema::hasColumn('absensi', 'jarak_meter')) {
                $table->unsignedInteger('jarak_meter')->nullable()->after('longitude');
            }
            if (!Schema::hasColumn('absensi', 'metode_absen')) {
                $table->string('metode_absen', 30)->nullable()->after('jarak_meter');
            }
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            foreach (['latitude', 'longitude', 'jarak_meter', 'metode_absen'] as $col) {
                if (Schema::hasColumn('absensi', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
