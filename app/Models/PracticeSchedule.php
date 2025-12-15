<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class PracticeSchedule extends Model
{
    use HasFactory;

    protected $table = 'practice_schedules';

    protected $fillable = [
        'title',
        'description',
        'scheduled_date',
        'start_time',
        'end_time',
        'pc_numbers_reserved',
        'created_by',
        'status',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'pc_numbers_reserved' => 'array',
    ];

    /**
     * Practice types for Glory game
     */
    public const PRACTICE_TYPES = [
        'Ranked Practice',
        'Scrim Match',
        'Strategy Review',
        'Hero Training',
        'Team Coordination',
        'Tournament Prep',
    ];

    /**
     * Get the supervisor who created this schedule
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all attendance records for this schedule
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(PracticeAttendance::class, 'schedule_id');
    }

    /**
     * Scope for upcoming schedules
     */
    public function scopeUpcoming($query)
    {
        return $query->where('status', 'upcoming')
            ->where('scheduled_date', '>=', Carbon::today())
            ->orderBy('scheduled_date')
            ->orderBy('start_time');
    }

    /**
     * Scope for today's schedules
     */
    public function scopeToday($query)
    {
        return $query->whereDate('scheduled_date', Carbon::today());
    }

    /**
     * Scope for this week's schedules
     */
    public function scopeThisWeek($query)
    {
        return $query->whereBetween('scheduled_date', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek(),
        ]);
    }

    /**
     * Get formatted date
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->scheduled_date->format('M d, Y (l)');
    }

    /**
     * Get formatted time range
     */
    public function getTimeRangeAttribute(): string
    {
        $start = Carbon::parse($this->start_time)->format('g:i A');
        $end = Carbon::parse($this->end_time)->format('g:i A');
        return "{$start} - {$end}";
    }

    /**
     * Check if schedule is happening now
     */
    public function getIsOngoingAttribute(): bool
    {
        if (!$this->scheduled_date->isToday()) {
            return false;
        }
        
        $now = Carbon::now();
        $start = Carbon::parse($this->scheduled_date->format('Y-m-d') . ' ' . $this->start_time);
        $end = Carbon::parse($this->scheduled_date->format('Y-m-d') . ' ' . $this->end_time);
        
        return $now->between($start, $end);
    }

    /**
     * Create attendance records for all active players when schedule is created
     */
    public static function booted()
    {
        static::created(function ($schedule) {
            $activePlayers = ProPlayer::active()->get();
            
            foreach ($activePlayers as $player) {
                PracticeAttendance::create([
                    'schedule_id' => $schedule->id,
                    'player_id' => $player->id,
                    'status' => 'pending',
                ]);
            }
        });
    }
}
