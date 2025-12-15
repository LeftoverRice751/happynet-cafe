<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProPlayer extends Model
{
    use HasFactory;

    protected $table = 'pro_players';

    protected $fillable = [
        'gamer_name',
        'gamer_tag',
        'role',
        'profile_photo',
        'contact_number',
        'email',
        'status',
        'notes',
    ];

    /**
     * The team name (constant for Happy Net Team)
     */
    public const TEAM_NAME = 'Happy Net Team';

    /**
     * The game they play (constant for Glory)
     */
    public const GAME_NAME = 'Glory';

    /**
     * Available roles in Glory game
     */
    public const ROLES = [
        'Tank',
        'Mage',
        'Marksman',
        'Support',
        'Assassin',
        'Fighter',
    ];

    /**
     * Get attendance records for this player
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(PracticeAttendance::class, 'player_id');
    }

    /**
     * Get attendance rate percentage
     */
    public function getAttendanceRateAttribute(): float
    {
        $total = $this->attendances()->count();
        if ($total === 0) {
            return 0;
        }
        
        $present = $this->attendances()
            ->whereIn('status', ['present', 'late'])
            ->count();
        
        return round(($present / $total) * 100, 1);
    }

    /**
     * Scope for active players only
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Boot method to handle model events
     */
    protected static function booted()
    {
        // When a new player is created, create attendance records for all upcoming schedules
        static::created(function ($player) {
            if ($player->status === 'active') {
                $upcomingSchedules = PracticeSchedule::where('scheduled_date', '>=', now()->toDateString())
                    ->where('status', '!=', 'cancelled')
                    ->get();

                foreach ($upcomingSchedules as $schedule) {
                    PracticeAttendance::firstOrCreate([
                        'schedule_id' => $schedule->id,
                        'player_id' => $player->id,
                    ], [
                        'status' => 'pending',
                    ]);
                }
            }
        });

        // When a player is updated to active, also create attendance for upcoming schedules
        static::updated(function ($player) {
            if ($player->wasChanged('status') && $player->status === 'active') {
                $upcomingSchedules = PracticeSchedule::where('scheduled_date', '>=', now()->toDateString())
                    ->where('status', '!=', 'cancelled')
                    ->get();

                foreach ($upcomingSchedules as $schedule) {
                    PracticeAttendance::firstOrCreate([
                        'schedule_id' => $schedule->id,
                        'player_id' => $player->id,
                    ], [
                        'status' => 'pending',
                    ]);
                }
            }
        });
    }
}
