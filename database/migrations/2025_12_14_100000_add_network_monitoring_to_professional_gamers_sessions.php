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
        Schema::table('professional_gamers_sessions', function (Blueprint $table) {
            $table->string('ip_address', 45)->nullable()->after('pc_number');
            $table->unsignedSmallInteger('ping_latency')->nullable()->after('ip_address'); // in milliseconds
            $table->timestamp('last_ping_at')->nullable()->after('ping_latency');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('professional_gamers_sessions', function (Blueprint $table) {
            $table->dropColumn(['ip_address', 'ping_latency', 'last_ping_at']);
        });
    }
};
