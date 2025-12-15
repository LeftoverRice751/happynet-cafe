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
        // Modify the role enum to include 'staff'
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('manager', 'supervisor', 'customer', 'staff') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'staff' from the enum (only if no users have 'staff' role)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('manager', 'supervisor', 'customer') NOT NULL");
    }
};
