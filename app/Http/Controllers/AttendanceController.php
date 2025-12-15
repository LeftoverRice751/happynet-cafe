<?php

namespace App\Http\Controllers;

use App\Models\PracticeAttendance;
use App\Models\PracticeSchedule;
use App\Models\ProPlayer;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Display attendance for a specific schedule
     */
    public function index(PracticeSchedule $schedule)
    {
        // Ensure all active players have attendance records for this schedule
        $activePlayers = ProPlayer::active()->get();
        foreach ($activePlayers as $player) {
            PracticeAttendance::firstOrCreate([
                'schedule_id' => $schedule->id,
                'player_id' => $player->id,
            ], [
                'status' => 'pending',
            ]);
        }

        $schedule->load(['attendances.player', 'creator']);
        
        return view('supervisor.attendance.index', [
            'schedule' => $schedule,
            'statuses' => PracticeAttendance::STATUSES,
            'teamName' => ProPlayer::TEAM_NAME,
        ]);
    }

    /**
     * Update a single attendance record
     */
    public function update(Request $request, PracticeAttendance $attendance)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,present,absent,late,excused'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        // Auto-set check-in time if marking as present or late
        if (in_array($validated['status'], ['present', 'late']) && !$attendance->check_in_time) {
            $validated['check_in_time'] = now();
        }

        $attendance->update($validated);

        return response()->json([
            'success' => true,
            'attendance' => $attendance->fresh()->load('player'),
        ]);
    }

    /**
     * Bulk update attendance for a schedule
     */
    public function bulkUpdate(Request $request, PracticeSchedule $schedule)
    {
        $validated = $request->validate([
            'attendances' => ['required', 'array'],
            'attendances.*.id' => ['required', 'exists:practice_attendance,id'],
            'attendances.*.status' => ['required', 'in:pending,present,absent,late,excused'],
            'attendances.*.notes' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($validated['attendances'] as $data) {
            $attendance = PracticeAttendance::find($data['id']);
            
            // Only update if belongs to this schedule
            if ($attendance->schedule_id !== $schedule->id) {
                continue;
            }

            $updateData = ['status' => $data['status']];
            
            if (isset($data['notes'])) {
                $updateData['notes'] = $data['notes'];
            }

            // Auto-set check-in time if marking as present or late
            if (in_array($data['status'], ['present', 'late']) && !$attendance->check_in_time) {
                $updateData['check_in_time'] = now();
            }

            $attendance->update($updateData);
        }

        return redirect()->route('supervisor.attendance.index', $schedule)
            ->with('success', 'Attendance updated successfully!');
    }

    /**
     * Mark all pending as present (quick action)
     */
    public function markAllPresent(PracticeSchedule $schedule)
    {
        $schedule->attendances()
            ->where('status', 'pending')
            ->update([
                'status' => 'present',
                'check_in_time' => now(),
            ]);

        return response()->json(['success' => true]);
    }

    /**
     * Check-in a player
     */
    public function checkIn(PracticeAttendance $attendance)
    {
        $attendance->update([
            'status' => 'present',
            'check_in_time' => now(),
        ]);

        return response()->json([
            'success' => true,
            'check_in_time' => $attendance->check_in_time->format('g:i A'),
        ]);
    }

    /**
     * Check-out a player
     */
    public function checkOut(PracticeAttendance $attendance)
    {
        $attendance->update([
            'check_out_time' => now(),
        ]);

        return response()->json([
            'success' => true,
            'check_out_time' => $attendance->check_out_time->format('g:i A'),
        ]);
    }

    /**
     * Get attendance summary/report
     */
    public function report(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        $players = ProPlayer::with(['attendances' => function ($query) use ($startDate, $endDate) {
            $query->whereHas('schedule', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('scheduled_date', [$startDate, $endDate]);
            });
        }])->get();

        $report = $players->map(function ($player) {
            $total = $player->attendances->count();
            $present = $player->attendances->whereIn('status', ['present', 'late'])->count();
            $absent = $player->attendances->where('status', 'absent')->count();
            $excused = $player->attendances->where('status', 'excused')->count();
            $late = $player->attendances->where('status', 'late')->count();

            return [
                'player' => $player,
                'total' => $total,
                'present' => $present,
                'absent' => $absent,
                'excused' => $excused,
                'late' => $late,
                'rate' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
            ];
        });

        return view('supervisor.attendance.report', [
            'report' => $report,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'teamName' => ProPlayer::TEAM_NAME,
        ]);
    }
}
