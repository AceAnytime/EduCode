<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_praktik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('materi_urutan')->nullable();
            $table->text('code');
            $table->text('output')->nullable();
            $table->text('error')->nullable();
            $table->text('feedback')->nullable();
            $table->decimal('rating', 3, 1)->nullable();
            $table->enum('status', ['pending', 'success', 'error'])->default('pending');
            $table->string('judul')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['status']);
            $table->index(['materi_urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_praktik');
    }
};