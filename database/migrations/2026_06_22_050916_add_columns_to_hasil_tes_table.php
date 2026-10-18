<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_tes', function (Blueprint $table) {
            // Cek apakah kolom sudah ada
            if (!Schema::hasColumn('hasil_tes', 'jawaban_detail')) {
                $table->json('jawaban_detail')->nullable()->after('skor');
            }

            if (!Schema::hasColumn('hasil_tes', 'jawaban_user')) {
                $table->json('jawaban_user')->nullable()->after('jawaban_detail');
            }

            if (!Schema::hasColumn('hasil_tes', 'tipe')) {
                $table->string('tipe')->nullable()->after('status');
            }

            if (!Schema::hasColumn('hasil_tes', 'percobaan')) {
                $table->integer('percobaan')->default(1)->after('tipe');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hasil_tes', function (Blueprint $table) {
            $table->dropColumn([
                'jawaban_detail',
                'jawaban_user',
                'tipe',
                'percobaan'
            ]);
        });
    }
};