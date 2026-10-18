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
        Schema::table('jawaban_siswa', function (Blueprint $table) {
            $table->foreignId('soal_id')->constrained('soal')->onDelete('cascade');
            $table->unique(['tes_id', 'soal_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jawaban_siswa', function (Blueprint $table) {
            $table->dropUnique(['tes_id', 'soal_id', 'user_id']);
            $table->dropForeign(['soal_id']);
            $table->dropColumn('soal_id');
        });
    }
};
