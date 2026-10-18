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
        Schema::create('materi', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->integer('urutan');
            $table->enum('gaya_belajar', ['visual', 'auditori', 'kinestetik', 'default']);
            $table->string('file')->nullable();
            $table->longText('konten')->nullable();
            $table->string('video_url')->nullable()->after('file');
            $table->boolean('is_default')->default(true);
            $table->timestamps();

            // Cegah duplikasi
            $table->unique(['urutan', 'gaya_belajar', 'is_default']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materi');
    }
};
