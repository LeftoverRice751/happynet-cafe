<?php

namespace App\Http\Controllers;

use App\Models\PcSession;
use App\Models\ProfessionalGamerSession;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ManagerDashboardController extends Controller
{
    public function index()
    {
        // Get revenue data for the last 30 days
        $dailyRevenue = PcSession::where('status', 'finished')
            ->where('start_time', '>=', Carbon::now()->subDays(30))
            ->selectRaw('DATE(start_time) as date, SUM(amount_paid) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('total', 'date')
            ->toArray();

        // Fill in missing dates with 0
        $chartLabels = [];
        $chartData = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = Carbon::parse($date)->format('M d');
            $chartData[] = (float) ($dailyRevenue[$date] ?? 0);
        }

        // Today's stats
        $todayRevenue = PcSession::where('status', 'finished')
            ->whereDate('start_time', Carbon::today())
            ->sum('amount_paid');

        $todaySessions = PcSession::whereDate('start_time', Carbon::today())->count();

        // This month's stats
        $monthRevenue = PcSession::where('status', 'finished')
            ->whereMonth('start_time', Carbon::now()->month)
            ->whereYear('start_time', Carbon::now()->year)
            ->sum('amount_paid');

        $monthSessions = PcSession::whereMonth('start_time', Carbon::now()->month)
            ->whereYear('start_time', Carbon::now()->year)
            ->count();

        // Active sessions count
        $activeSessions = PcSession::where('status', 'active')->count();
        $activeGamerSessions = ProfessionalGamerSession::where('status', 'active')->count();

        return view('manager.dashboard', [
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
            'todayRevenue' => $todayRevenue,
            'todaySessions' => $todaySessions,
            'monthRevenue' => $monthRevenue,
            'monthSessions' => $monthSessions,
            'activeSessions' => $activeSessions,
            'activeGamerSessions' => $activeGamerSessions,
        ]);
    }

    public function dailyReport(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        $parsedDate = Carbon::parse($date);

        $sessions = PcSession::where('status', 'finished')
            ->whereDate('start_time', $parsedDate)
            ->with('handler')
            ->orderBy('start_time')
            ->get();

        $totalRevenue = $sessions->sum('amount_paid');
        $totalSessions = $sessions->count();

        return view('manager.reports.daily', [
            'sessions' => $sessions,
            'date' => $parsedDate,
            'totalRevenue' => $totalRevenue,
            'totalSessions' => $totalSessions,
        ]);
    }

    public function monthlyReport(Request $request)
    {
        $month = $request->get('month', Carbon::now()->format('Y-m'));
        $parsedDate = Carbon::parse($month . '-01');

        $sessions = PcSession::where('status', 'finished')
            ->whereMonth('start_time', $parsedDate->month)
            ->whereYear('start_time', $parsedDate->year)
            ->orderBy('start_time')
            ->get();

        // Group by date
        $dailyBreakdown = $sessions->groupBy(fn($s) => Carbon::parse($s->start_time)->format('Y-m-d'))
            ->map(fn($group) => [
                'count' => $group->count(),
                'revenue' => $group->sum('amount_paid'),
            ]);

        $totalRevenue = $sessions->sum('amount_paid');
        $totalSessions = $sessions->count();

        return view('manager.reports.monthly', [
            'dailyBreakdown' => $dailyBreakdown,
            'month' => $parsedDate,
            'totalRevenue' => $totalRevenue,
            'totalSessions' => $totalSessions,
        ]);
    }
}
