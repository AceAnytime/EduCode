<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_praktik', function (Blueprint $table) {
            // Ubah default status dari 'pending' ke 'error'
            $table->string('status')->default('error')->change();
        });
    }

    public function down(): void
    {
        Schema::table('hasil_praktik', function (Blueprint $table) {
            $table->string('status')->default('pending')->change();
        });
    }
};
