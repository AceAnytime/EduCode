<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel tes
        if (!Schema::hasTable('tes')) {
            Schema::create('tes', function (Blueprint $table) {
                $table->id();
                $table->integer('materi_urutan');
                $table->string('tipe'); // 'tes' atau 'latihan'
                $table->integer('nilai_lulus')->default(70);
                $table->integer('soal_count')->default(0);
                $table->boolean('is_default')->default(false);
                $table->timestamps();
            });
        }

        // Tabel soal
        if (!Schema::hasTable('soal')) {
            Schema::create('soal', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tes_id')->constrained('tes')->onDelete('cascade');
                $table->string('tipe'); // 'pg' atau 'esai'
                $table->text('pertanyaan');
                $table->string('gambar')->nullable();
                $table->text('opsi_a')->nullable();
                $table->text('opsi_b')->nullable();
                $table->text('opsi_c')->nullable();
                $table->text('opsi_d')->nullable();
                $table->string('jawaban_pg')->nullable();
                $table->text('jawaban_esai')->nullable();
                $table->boolean('is_default')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('soal');
        Schema::dropIfExists('tes');
    }
};
