<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Pro Players table for Happy Net Team (Glory game)
     */
    public function up(): void
    {
        Schema::create('pro_players', function (Blueprint $table) {
            $table->id();
            
            // Player identity
            $table->string('gamer_name');
            $table->string('gamer_tag')->unique(); // In-game name (IGN)
            
            // Role in Glory game (e.g., Tank, Mage, Marksman, Support, Assassin)
            $table->string('role')->nullable();
            
            // Profile photo path
            $table->string('profile_photo')->nullable();
            
            // Contact info
            $table->string('contact_number')->nullable();
            $table->string('email')->nullable();
            
            // Player status
            $table->enum('status', ['active', 'inactive', 'benched'])->default('active');
            
            // Notes about the player
            $table->text('notes')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pro_players');
    }
};
