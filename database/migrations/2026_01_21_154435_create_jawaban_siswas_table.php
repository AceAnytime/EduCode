<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jawaban_siswa', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tes_id')
                ->constrained('tes')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('jawaban', 5);
            $table->integer('nilai')->nullable();
            $table->text('feedback_ai')->nullable();

            $table->timestamps();

            // 🔒 mencegah siswa menjawab soal yg sama 2x (soal_id akan ditambahkan nanti)
            $table->unique(['tes_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('jawaban_siswa');
    }
};
