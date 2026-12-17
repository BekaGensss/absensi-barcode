<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('absensi', 'status_verifikasi')) {
            Schema::table('absensi', function (Blueprint $table) {
                $table->string('status_verifikasi', 30)->nullable()->after('keterangan');
            });
        }

        if (!Schema::hasTable('mata_pelajarans')) {
            Schema::create('mata_pelajarans', function (Blueprint $table) {
                $table->id();
                $table->string('kode_mapel', 30)->unique();
                $table->string('nama_mapel');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('jadwal_mengajars')) {
            Schema::create('jadwal_mengajars', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
                $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajarans')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('hari', 20);
                $table->time('jam_mulai');
                $table->time('jam_selesai');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('aksi', 100);
                $table->text('deskripsi');
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('jadwal_mengajars');
        Schema::dropIfExists('mata_pelajarans');
        if (Schema::hasColumn('absensi', 'status_verifikasi')) {
            Schema::table('absensi', function (Blueprint $table) {
                $table->dropColumn('status_verifikasi');
            });
        }
    }
};
