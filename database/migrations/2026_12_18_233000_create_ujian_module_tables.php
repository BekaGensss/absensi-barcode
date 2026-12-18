<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periode_ujians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->string('nama_periode');
            $table->enum('jenis', ['UTS', 'UAS'])->default('UTS');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('ruang_ujians', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ruang', 30)->unique();
            $table->string('nama_ruang');
            $table->unsignedInteger('kapasitas')->default(30);
            $table->timestamps();
        });

        Schema::create('jadwal_ujians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_ujian_id')->constrained('periode_ujians')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajarans')->cascadeOnDelete();
            $table->foreignId('ruang_ujian_id')->constrained('ruang_ujians')->cascadeOnDelete();
            $table->foreignId('pengawas_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->unsignedInteger('durasi_menit')->default(90);
            $table->string('token_ujian', 10);
            $table->timestamps();
        });

        Schema::create('peserta_ujians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_ujian_id')->constrained('periode_ujians')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('ruang_ujian_id')->constrained('ruang_ujians')->cascadeOnDelete();
            $table->string('nomor_peserta', 40);
            $table->unsignedInteger('nomor_kursi');
            $table->boolean('is_eligible')->default(true);
            $table->string('catatan_kelayakan')->nullable();
            $table->timestamps();

            $table->unique(['periode_ujian_id', 'siswa_id']);
            $table->unique(['periode_ujian_id', 'nomor_peserta']);
        });

        Schema::create('absensi_ujians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_ujian_id')->constrained('jadwal_ujians')->cascadeOnDelete();
            $table->foreignId('peserta_ujian_id')->constrained('peserta_ujians')->cascadeOnDelete();
            $table->enum('status', ['Hadir', 'Izin', 'Sakit', 'Alpa'])->default('Hadir');
            $table->timestamp('waktu_scan')->nullable();
            $table->string('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['jadwal_ujian_id', 'peserta_ujian_id']);
        });

        Schema::create('berita_acara_ujians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_ujian_id')->unique()->constrained('jadwal_ujians')->cascadeOnDelete();
            $table->foreignId('pengawas_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('jumlah_seharusnya')->default(0);
            $table->unsignedInteger('jumlah_hadir')->default(0);
            $table->unsignedInteger('jumlah_tidak_hadir')->default(0);
            $table->text('catatan_kejadian')->nullable();
            $table->enum('status', ['Draft', 'Final'])->default('Draft');
            $table->timestamp('disahkan_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('bank_soals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_ujian_id')->constrained('jadwal_ujians')->cascadeOnDelete();
            $table->enum('tipe', ['pg', 'esai'])->default('pg');
            $table->text('pertanyaan');
            $table->string('opsi_a')->nullable();
            $table->string('opsi_b')->nullable();
            $table->string('opsi_c')->nullable();
            $table->string('opsi_d')->nullable();
            $table->string('opsi_e')->nullable();
            $table->string('kunci_jawaban', 5)->nullable();
            $table->decimal('bobot', 6, 2)->default(10);
            $table->timestamps();
        });

        Schema::create('sesi_ujians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_ujian_id')->constrained('jadwal_ujians')->cascadeOnDelete();
            $table->foreignId('peserta_ujian_id')->constrained('peserta_ujians')->cascadeOnDelete();
            $table->timestamp('waktu_mulai')->nullable();
            $table->timestamp('waktu_selesai')->nullable();
            $table->unsignedInteger('tab_switch_count')->default(0);
            $table->decimal('nilai_pg', 6, 2)->default(0);
            $table->decimal('nilai_esai', 6, 2)->default(0);
            $table->decimal('nilai_akhir', 6, 2)->default(0);
            $table->enum('status', ['Mengerjakan', 'Menunggu Koreksi', 'Selesai'])->default('Mengerjakan');
            $table->timestamps();

            $table->unique(['jadwal_ujian_id', 'peserta_ujian_id']);
        });

        Schema::create('jawaban_siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesi_ujian_id')->constrained('sesi_ujians')->cascadeOnDelete();
            $table->foreignId('bank_soal_id')->constrained('bank_soals')->cascadeOnDelete();
            $table->text('jawaban')->nullable();
            $table->boolean('is_benar')->nullable();
            $table->decimal('skor', 6, 2)->default(0);
            $table->timestamps();

            $table->unique(['sesi_ujian_id', 'bank_soal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaban_siswas');
        Schema::dropIfExists('sesi_ujians');
        Schema::dropIfExists('bank_soals');
        Schema::dropIfExists('berita_acara_ujians');
        Schema::dropIfExists('absensi_ujians');
        Schema::dropIfExists('peserta_ujians');
        Schema::dropIfExists('jadwal_ujians');
        Schema::dropIfExists('ruang_ujians');
        Schema::dropIfExists('periode_ujians');
    }
};
