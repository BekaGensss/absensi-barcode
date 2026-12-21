<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dudis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_dudi');
            $table->string('bidang_usaha')->nullable();
            $table->text('alamat')->nullable();
            $table->string('kontak', 100)->nullable();
            $table->string('pembimbing_dudi')->nullable();
            $table->unsignedSmallInteger('kuota')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('prakerin_penempatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('dudi_id')->constrained('dudis')->cascadeOnDelete();
            $table->foreignId('pembimbing_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->enum('status', ['aktif', 'selesai', 'dibatalkan'])->default('aktif');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('prakerin_jurnals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penempatan_id')->constrained('prakerin_penempatans')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->text('kegiatan');
            $table->string('foto')->nullable();
            $table->enum('status_verifikasi', ['menunggu', 'disetujui', 'revisi'])->default('menunggu');
            $table->text('catatan_pembimbing')->nullable();
            $table->timestamps();
        });

        Schema::create('prakerin_nilais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penempatan_id')->unique()->constrained('prakerin_penempatans')->cascadeOnDelete();
            $table->decimal('nilai_sikap', 5, 2)->default(0);
            $table->decimal('nilai_kompetensi', 5, 2)->default(0);
            $table->decimal('nilai_laporan', 5, 2)->default(0);
            $table->decimal('nilai_akhir', 5, 2)->default(0);
            $table->string('predikat', 2)->nullable();
            $table->text('catatan')->nullable();
            $table->string('nomor_sertifikat')->nullable();
            $table->date('tanggal_sertifikat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prakerin_nilais');
        Schema::dropIfExists('prakerin_jurnals');
        Schema::dropIfExists('prakerin_penempatans');
        Schema::dropIfExists('dudis');
    }
};
