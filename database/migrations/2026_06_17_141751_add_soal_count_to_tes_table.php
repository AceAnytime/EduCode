<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tes', function (Blueprint $table) {
            $table->integer('soal_count')->default(0)->after('tipe');
        });
    }

    public function down(): void
    {
        Schema::table('tes', function (Blueprint $table) {
            $table->dropColumn('soal_count');
        });
    }
};
