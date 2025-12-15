<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfessionalGamerSession extends Model
{
    use HasFactory;

    protected $table = 'professional_gamers_sessions';

    protected $fillable = [
        'gamer_name',
        'gamer_tag',
        'team_id',
        'pc_number',
        'ip_address',
        'ping_latency',
        'last_ping_at',
        'start_time',
        'end_time',
        'handled_by',
        'status',
    ];

    protected $casts = [
        'last_ping_at' => 'datetime',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function team()
    {
        return $this->belongsTo(ProTeam::class, 'team_id');
    }

    /**
     * Get ping status label based on latency
     */
    public function getPingStatusAttribute(): string
    {
        if ($this->ping_latency === null) {
            return 'unknown';
        }
        if ($this->ping_latency < 30) {
            return 'excellent';
        }
        if ($this->ping_latency < 60) {
            return 'good';
        }
        if ($this->ping_latency < 100) {
            return 'fair';
        }
        return 'poor';
    }
}
