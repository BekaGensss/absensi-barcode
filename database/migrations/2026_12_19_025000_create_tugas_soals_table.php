<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas_soals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->cascadeOnDelete();
            $table->enum('tipe', ['pg', 'esai'])->default('pg');
            $table->text('pertanyaan');
            $table->json('opsi_json')->nullable();
            $table->string('kunci_jawaban', 5)->nullable();
            $table->decimal('bobot', 6, 2)->default(10);
            $table->timestamps();
        });

        Schema::table('nilai_tugas', function (Blueprint $table) {
            $table->json('jawaban_tugas_json')->nullable()->after('file_jawaban');
        });
    }

    public function down(): void
    {
        Schema::table('nilai_tugas', function (Blueprint $table) {
            $table->dropColumn('jawaban_tugas_json');
        });
        Schema::dropIfExists('tugas_soals');
    }
};
