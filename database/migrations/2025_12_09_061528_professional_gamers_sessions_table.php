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
        Schema::create('professional_gamers_sessions', function (Blueprint $table) {
            $table->id();

            //pangalan ng mga gamers
            $table->string('gamer_name');
            $table->string('gamer_tag')->nullable();


            //single team lang naman eh
            $table->foreignId('team_id')
            ->nullable()
            ->constrained('pro_team');


            //ginamit na pc
            $table->unsignedTinyInteger('pc_number');


            //time logs (for supervisor monitoring)
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();


            //mag hahandle (supervisor)
            $table->foreignId('handled_by')->constrained('users');


        //status ng bawat pc
        $table->enum('status', ['active', 'finished', 'paused'])
          ->default('active');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('professional_gamers_sessions');
    }
};
