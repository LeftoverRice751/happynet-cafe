<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add 'pending' status to pc_sessions for sessions that are created but not yet started by customer login
        DB::statement("ALTER TABLE pc_sessions MODIFY COLUMN status ENUM('active', 'finished', 'paused', 'pending') NOT NULL DEFAULT 'active'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE pc_sessions MODIFY COLUMN status ENUM('active', 'finished', 'paused') NOT NULL DEFAULT 'active'");
    }
};
