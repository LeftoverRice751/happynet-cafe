<?php

namespace App\Http\Controllers;

use App\Models\PracticeSchedule;
use App\Models\ProPlayer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PracticeScheduleController extends Controller
{
    /**
     * Display listing of schedules
     */
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'upcoming');
        
        $query = PracticeSchedule::with('creator', 'attendances.player');
        
        switch ($filter) {
            case 'today':
                $schedules = $query->today()->orderBy('start_time')->get();
                break;
            case 'week':
                $schedules = $query->thisWeek()->orderBy('scheduled_date')->orderBy('start_time')->get();
                break;
            case 'all':
                $schedules = $query->orderByDesc('scheduled_date')->orderBy('start_time')->get();
                break;
            default: // upcoming
                $schedules = $query->upcoming()->get();
        }
        
        return view('supervisor.schedules.index', [
            'schedules' => $schedules,
            'filter' => $filter,
            'practiceTypes' => PracticeSchedule::PRACTICE_TYPES,
            'teamName' => ProPlayer::TEAM_NAME,
        ]);
    }

    /**
     * Store a new schedule
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'pc_numbers_reserved' => ['nullable', 'array'],
            'pc_numbers_reserved.*' => ['integer', 'min:1', 'max:50'],
        ]);

        $validated['created_by'] = Auth::id();
        $validated['status'] = 'upcoming';

        PracticeSchedule::create($validated);

        return redirect()->route('supervisor.schedules.index')
            ->with('success', 'Practice schedule created! Attendance records generated for all active players.');
    }

    /**
     * Show schedule details with attendance
     */
    public function show(PracticeSchedule $schedule)
    {
        $schedule->load(['creator', 'attendances.player']);
        
        return view('supervisor.schedules.show', [
            'schedule' => $schedule,
            'teamName' => ProPlayer::TEAM_NAME,
        ]);
    }

    /**
     * Update schedule
     */
    public function update(Request $request, PracticeSchedule $schedule)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'scheduled_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'pc_numbers_reserved' => ['nullable', 'array'],
            'pc_numbers_reserved.*' => ['integer', 'min:1', 'max:50'],
            'status' => ['required', 'in:upcoming,ongoing,completed,cancelled'],
        ]);

        $schedule->update($validated);

        return redirect()->route('supervisor.schedules.index')
            ->with('success', 'Schedule updated successfully!');
    }

    /**
     * Update schedule status only
     */
    public function updateStatus(Request $request, PracticeSchedule $schedule)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:upcoming,ongoing,completed,cancelled'],
        ]);

        $schedule->update($validated);

        return response()->json(['success' => true, 'status' => $schedule->status]);
    }

    /**
     * Delete schedule
     */
    public function destroy(PracticeSchedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('supervisor.schedules.index')
            ->with('success', 'Schedule deleted.');
    }

    /**
     * API: Get upcoming schedules (for team portal)
     */
    public function getUpcoming()
    {
        $schedules = PracticeSchedule::upcoming()
            ->with('attendances.player')
            ->take(10)
            ->get()
            ->map(function ($schedule) {
                return [
                    'id' => $schedule->id,
                    'title' => $schedule->title,
                    'description' => $schedule->description,
                    'date' => $schedule->formatted_date,
                    'time' => $schedule->time_range,
                    'scheduled_date' => $schedule->scheduled_date->format('Y-m-d'),
                    'start_time' => $schedule->start_time,
                    'status' => $schedule->status,
                    'pc_numbers' => $schedule->pc_numbers_reserved,
                ];
            });

        return response()->json($schedules);
    }
}
