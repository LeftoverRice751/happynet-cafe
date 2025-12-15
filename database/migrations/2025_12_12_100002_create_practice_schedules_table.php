<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Practice Schedules for Happy Net Team
     */
    public function up(): void
    {
        Schema::create('practice_schedules', function (Blueprint $table) {
            $table->id();
            
            // Schedule details
            $table->string('title'); // e.g., "Scrim vs Enemy Team", "Rank Grind", "Strategy Review"
            $table->text('description')->nullable();
            
            // Date and time
            $table->date('scheduled_date');
            $table->time('start_time');
            $table->time('end_time');
            
            // Reserved PCs (JSON array of PC numbers)
            $table->json('pc_numbers_reserved')->nullable();
            
            // Who created this schedule (supervisor)
            $table->foreignId('created_by')
                ->constrained('users')
                ->onDelete('cascade');
            
            // Schedule status
            $table->enum('status', ['upcoming', 'ongoing', 'completed', 'cancelled'])
                ->default('upcoming');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('practice_schedules');
    }
};
