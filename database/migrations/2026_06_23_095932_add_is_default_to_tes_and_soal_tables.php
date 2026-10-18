<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tes', function (Blueprint $table) {
            $table->boolean('is_default')->default(false)->after('nilai_lulus');
        });

        Schema::table('soal', function (Blueprint $table) {
            $table->boolean('is_default')->default(false)->after('jawaban_esai');
        });
    }

    public function down()
    {
        Schema::table('tes', function (Blueprint $table) {
            $table->dropColumn('is_default');
        });

        Schema::table('soal', function (Blueprint $table) {
            $table->dropColumn('is_default');
        });
    }
};
