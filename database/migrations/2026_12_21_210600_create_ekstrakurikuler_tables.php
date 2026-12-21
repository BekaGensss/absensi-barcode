<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ekstrakurikulers', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ekskul', 150);
            $table->string('pembina', 150)->nullable();
            $table->string('jadwal', 150)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('nilai_ekstrakurikulers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('ekstrakurikuler_id')->constrained('ekstrakurikulers')->cascadeOnDelete();
            $table->string('predikat', 30)->default('Baik');
            $table->string('keterangan', 300)->nullable();
            $table->timestamps();
            $table->unique(['tahun_ajaran_id', 'siswa_id', 'ekstrakurikuler_id'], 'nilai_ekskul_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_ekstrakurikulers');
        Schema::dropIfExists('ekstrakurikulers');
    }
};
