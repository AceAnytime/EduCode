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
        // For SQLite, we need to recreate the table without the constraint
        Schema::table('jawaban_siswa', function (Blueprint $table) {
            // Drop the unique constraint if it exists
            try {
                $table->dropUnique(['tes_id', 'user_id']);
            } catch (\Exception $e) {
                // Constraint might not exist, continue
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jawaban_siswa', function (Blueprint $table) {
            $table->unique(['tes_id', 'user_id']);
        });
    }
};
