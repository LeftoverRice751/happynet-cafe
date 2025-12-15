<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticeAttendance extends Model
{
    use HasFactory;

    protected $table = 'practice_attendance';

    protected $fillable = [
        'schedule_id',
        'player_id',
        'check_in_time',
        'check_out_time',
        'status',
        'notes',
    ];

    protected $casts = [
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
    ];

    /**
     * Attendance status options
     */
    public const STATUSES = [
        'pending' => 'Pending',
        'present' => 'Present',
        'absent' => 'Absent',
        'late' => 'Late',
        'excused' => 'Excused',
    ];

    /**
     * Get the practice schedule
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(PracticeSchedule::class, 'schedule_id');
    }

    /**
     * Get the player
     */
    public function player(): BelongsTo
    {
        return $this->belongsTo(ProPlayer::class, 'player_id');
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'present' => 'green',
            'absent' => 'red',
            'late' => 'yellow',
            'excused' => 'blue',
            default => 'gray',
        };
    }

    /**
     * Mark as present with check-in time
     */
    public function markPresent(): void
    {
        $this->update([
            'status' => 'present',
            'check_in_time' => now(),
        ]);
    }

    /**
     * Mark check-out time
     */
    public function markCheckOut(): void
    {
        $this->update([
            'check_out_time' => now(),
        ]);
    }
}
