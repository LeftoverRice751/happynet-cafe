<?php

namespace App\Http\Controllers;

use App\Models\ProfessionalGamerSession;
use App\Models\ProTeam;
use App\Models\ProPlayer;
use App\Models\PracticeSchedule;
use App\Models\PracticeAttendance;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SupervisorDashboardController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'sessions');
        
        // Always load sessions data for sessions tab
        $activeSessions = ProfessionalGamerSession::with('team')->where('status', 'active')->get();
        $pendingSessions = ProfessionalGamerSession::with('team')->where('status', 'pending')->get();
        $teams = ProTeam::orderBy('team_name')->get();
        
        // Load tab-specific data
        $players = collect();
        $schedules = collect();
        $attendanceData = [];
        
        if ($tab === 'players') {
            $players = ProPlayer::orderBy('gamer_name')->get();
        }
        
        if ($tab === 'schedules') {
            $filter = $request->get('filter', 'upcoming');
            $query = PracticeSchedule::with('creator')->orderBy('scheduled_date', 'desc')->orderBy('start_time', 'desc');
            
            switch ($filter) {
                case 'today':
                    $query->whereDate('scheduled_date', Carbon::today());
                    break;
                case 'week':
                    $query->whereBetween('scheduled_date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                    break;
                case 'upcoming':
                    $query->where('scheduled_date', '>=', Carbon::today())->orderBy('scheduled_date', 'asc')->orderBy('start_time', 'asc');
                    break;
                case 'all':
                default:
                    break;
            }
            
            $schedules = $query->get();
        }
        
        if ($tab === 'attendance') {
            $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->toDateString());
            $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->toDateString());
            
            $players = ProPlayer::with(['attendances' => function ($q) use ($startDate, $endDate) {
                $q->whereHas('schedule', function ($sq) use ($startDate, $endDate) {
                    $sq->whereBetween('scheduled_date', [$startDate, $endDate]);
                });
            }])->orderBy('gamer_name')->get();
            
            $totalSchedules = PracticeSchedule::whereBetween('scheduled_date', [$startDate, $endDate])->count();
            
            $attendanceData = [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'total_schedules' => $totalSchedules,
            ];
        }

        return view('supervisor.dashboard', [
            'tab' => $tab,
            'activeSessions' => $activeSessions,
            'pendingSessions' => $pendingSessions,
            'teams' => $teams,
            'players' => $players,
            'schedules' => $schedules,
            'attendanceData' => $attendanceData,
            'filter' => $request->get('filter', 'upcoming'),
        ]);
    }
}
