<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hasil_tes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tes_id')->constrained('tes')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->integer('skor')->nullable();
            $table->enum('status', ['lulus', 'tidak_lulus']);

            // Kolom dari migrasi kedua (langsung ditambahkan di sini)
            $table->integer('durasi')->default(0)->after('skor');
            $table->integer('skor_dasar')->default(0)->after('durasi');

            // Field lain yang sudah ada
            $table->json('jawaban_detail')->nullable();
            $table->json('jawaban_user')->nullable();
            $table->string('tipe')->default('tes');
            $table->integer('percobaan')->default(1);

            $table->timestamps();

            // Index biasa (bukan unique)
            $table->index(['tes_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_tes');
    }
};
