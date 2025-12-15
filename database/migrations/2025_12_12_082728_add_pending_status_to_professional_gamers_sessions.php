<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify enum to include 'pending' status
        DB::statement("ALTER TABLE professional_gamers_sessions MODIFY COLUMN status ENUM('pending', 'active', 'finished', 'paused') DEFAULT 'active'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original enum without 'pending'
        DB::statement("ALTER TABLE professional_gamers_sessions MODIFY COLUMN status ENUM('active', 'finished', 'paused') DEFAULT 'active'");
    }
};
