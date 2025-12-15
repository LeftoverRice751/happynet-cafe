<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Attendance tracking for practice sessions
     */
    public function up(): void
    {
        Schema::create('practice_attendance', function (Blueprint $table) {
            $table->id();
            
            // Link to schedule and player
            $table->foreignId('schedule_id')
                ->constrained('practice_schedules')
                ->onDelete('cascade');
            
            $table->foreignId('player_id')
                ->constrained('pro_players')
                ->onDelete('cascade');
            
            // Time tracking
            $table->timestamp('check_in_time')->nullable();
            $table->timestamp('check_out_time')->nullable();
            
            // Attendance status
            $table->enum('status', ['pending', 'present', 'absent', 'late', 'excused'])
                ->default('pending');
            
            // Notes (reason for absence/late, etc.)
            $table->text('notes')->nullable();
            
            // Unique constraint: one attendance record per player per schedule
            $table->unique(['schedule_id', 'player_id']);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('practice_attendance');
    }
};
