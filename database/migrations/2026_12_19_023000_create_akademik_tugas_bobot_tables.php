<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bobot_nilais', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 40)->unique();
            $table->string('nama_komponen', 100);
            $table->decimal('persentase', 5, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });

        DB::table('bobot_nilais')->insert([
            ['kode' => 'kehadiran', 'nama_komponen' => 'Kehadiran', 'persentase' => 10, 'is_active' => true, 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['kode' => 'tugas', 'nama_komponen' => 'e-Tugas', 'persentase' => 20, 'is_active' => true, 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['kode' => 'uts', 'nama_komponen' => 'UTS', 'persentase' => 30, 'is_active' => true, 'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kode' => 'uas', 'nama_komponen' => 'UAS', 'persentase' => 40, 'is_active' => true, 'urutan' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajarans')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->date('deadline')->nullable();
            $table->timestamps();
        });

        Schema::create('nilai_tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->decimal('nilai', 5, 2)->default(0);
            $table->string('catatan')->nullable();
            $table->timestamps();

            $table->unique(['tugas_id', 'siswa_id']);
        });

        Schema::table('nilai_rapors', function (Blueprint $table) {
            $table->decimal('nilai_kehadiran', 5, 2)->default(0)->after('mata_pelajaran_id');
        });
    }

    public function down(): void
    {
        Schema::table('nilai_rapors', function (Blueprint $table) {
            $table->dropColumn('nilai_kehadiran');
        });
        Schema::dropIfExists('nilai_tugas');
        Schema::dropIfExists('tugas');
        Schema::dropIfExists('bobot_nilais');
    }
};
