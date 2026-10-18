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
        // Drop foreign keys first
        Schema::table('jawaban_siswa', function (Blueprint $table) {
            $table->dropForeign(['tes_id']);
            $table->dropForeign(['soal_id']);
            $table->dropForeign(['user_id']);
        });

        // Drop the old unique index
        Schema::table('jawaban_siswa', function (Blueprint $table) {
            $table->dropUnique(['tes_id', 'soal_id', 'user_id']);
        });

        // Recreate foreign keys
        Schema::table('jawaban_siswa', function (Blueprint $table) {
            $table->foreign('tes_id')->references('id')->on('tes')->onDelete('cascade');
            $table->foreign('soal_id')->references('id')->on('soal')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Add new unique constraint
        Schema::table('jawaban_siswa', function (Blueprint $table) {
            $table->unique(['tes_id', 'soal_id', 'user_id', 'is_latihan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jawaban_siswa', function (Blueprint $table) {
            $table->dropUnique(['tes_id', 'soal_id', 'user_id', 'is_latihan']);
            $table->unique(['tes_id', 'soal_id', 'user_id']);
        });
    }
};
