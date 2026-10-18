<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materi_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->integer('materi_urutan');
            $table->boolean('selesai')->default(false);
            $table->boolean('tes_lulus')->default(false); // 🔥 TAMBAHKAN INI
            $table->timestamps();

            $table->unique(['user_id', 'materi_urutan']);
            $table->index(['user_id', 'materi_urutan']); // 🔥 TAMBAHKAN INDEX
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi_progress');
    }
};