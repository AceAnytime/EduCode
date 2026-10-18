<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_praktik', function (Blueprint $table) {
            if (!Schema::hasColumn('hasil_praktik', 'materi_urutan')) {
                $table->integer('materi_urutan')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('hasil_praktik', 'error')) {
                $table->text('error')->nullable()->after('output');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hasil_praktik', function (Blueprint $table) {
            $table->dropColumn(['materi_urutan', 'error']);
        });
    }
};