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
        Schema::create('pc_sessions', function (Blueprint $table) {
            $table->id();

            //pangalan ng customer tsaala yung pc number
            $table->string('customer_name');
            $table->unsignedTinyInteger('pc_number');


            //computation ng bayad tsaka oras
            $table->decimal('amount_paid', 8, 2);
            $table->integer('minutes_given');
            $table->integer('minutes_remaining');

            //start tsaka end time
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();

            //sino naka assign
            $table->foreignId('handled_by')->constrained('users');

            //track status
            $table->enum('status', ['active', 'finished', 'paused'])->default('active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pc_sessions');
    }
};
