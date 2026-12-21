<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelulusans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->string('nomor_skl', 100)->nullable();
            $table->decimal('nilai_rata_rapor', 5, 2)->default(0);
            $table->enum('status', ['lulus', 'tidak_lulus', 'ditunda'])->default('lulus');
            $table->date('tanggal_lulus')->nullable();
            $table->string('catatan', 500)->nullable();
            $table->timestamps();
            $table->unique(['tahun_ajaran_id', 'siswa_id'], 'kelulusan_ta_siswa_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelulusans');
    }
};
