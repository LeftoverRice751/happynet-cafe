<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\ManagerDashboardController;
use App\Http\Controllers\SupervisorDashboardController;
use App\Http\Controllers\PcSessionController;
use App\Http\Controllers\ProfessionalGamerSessionController;
use App\Http\Controllers\Floor1ClientLoginController;
use App\Http\Controllers\Floor2ProClientLoginController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Client PC login simulations (public)
Route::get('/client-floor1/login', [Floor1ClientLoginController::class, 'showLogin'])->name('client.floor1.login');
Route::post('/client-floor1/login', [Floor1ClientLoginController::class, 'authenticate'])->name('client.floor1.login.attempt');
Route::post('/client-floor1/walkin-login', [Floor1ClientLoginController::class, 'authenticateWalkIn'])->name('client.floor1.walkin-login');
Route::post('/client-floor1/heartbeat', [Floor1ClientLoginController::class, 'heartbeat'])->name('client.floor1.heartbeat');
Route::post('/client-floor1/logout', [Floor1ClientLoginController::class, 'endSession'])->name('client.floor1.logout');

Route::get('/client-floor2/login', [Floor2ProClientLoginController::class, 'showLogin'])->name('client.floor2.login');
Route::post('/client-floor2/login', [Floor2ProClientLoginController::class, 'authenticate'])->name('client.floor2.login.attempt');
Route::post('/client-floor2/heartbeat', [Floor2ProClientLoginController::class, 'heartbeat'])->name('client.floor2.heartbeat');
Route::post('/client-floor2/logout', [Floor2ProClientLoginController::class, 'endSession'])->name('client.floor2.logout');

Route::middleware(['auth', 'verified'])->get('dashboard', function (Request $request) {
    $user = $request->user();

    if ($user && $user->role === 'staff') {
        return redirect()->route('staff.dashboard');
    }

    if ($user && $user->role === 'manager') {
        return redirect()->route('manager.dashboard');
    }

    if ($user && $user->role === 'supervisor') {
        return redirect()->route('supervisor.dashboard');
    }

    return view('dashboard');
})->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');

    // Staff routes (billing, PC sessions)
    Route::middleware(['staff'])->group(function () {
        Route::get('/staff/dashboard', [StaffDashboardController::class, 'index'])->name('staff.dashboard');
        Route::post('/staff/create-customer-account', [StaffDashboardController::class, 'storeCustomerAccount'])->name('staff.create-customer-account');
        Route::post('/staff/account/{user}/reset-temp-password', [StaffDashboardController::class, 'resetTempPassword'])->name('staff.account.reset-temp');
        Route::get('/staff/sessions/status', [StaffDashboardController::class, 'getSessionsStatus'])->name('staff.sessions.status');

        Route::post('/staff/pc-session/walk-in', [PcSessionController::class, 'createForWalkIn'])->name('staff.pc-session.walk-in');
        Route::post('/staff/pc-session/customer', [PcSessionController::class, 'createForCustomer'])->name('staff.pc-session.customer');
        Route::post('/staff/pc-session/start/{pcSession}', [PcSessionController::class, 'startSession'])->name('staff.pc-session.start');
        Route::post('/staff/pc-session/end/{pcSession}', [PcSessionController::class, 'endSession'])->name('staff.pc-session.end');
        Route::post('/staff/pc-session/pause/{pcSession}', [PcSessionController::class, 'pauseSession'])->name('staff.pc-session.pause');
        Route::post('/staff/pc-session/resume/{pcSession}', [PcSessionController::class, 'resumeSession'])->name('staff.pc-session.resume');
        Route::get('/staff/pc-session/password/{pcSession}', [PcSessionController::class, 'sessionPassword'])->name('staff.pc-session.password');
        Route::get('/staff/pc-session/receipt/{pcSession}', [PcSessionController::class, 'receipt'])->name('staff.pc-session.receipt');
    });

    // Manager routes (analytics, reports)
    Route::middleware(['manager'])->group(function () {
        Route::get('/manager/dashboard', [ManagerDashboardController::class, 'index'])->name('manager.dashboard');
        Route::get('/manager/reports/daily', [ManagerDashboardController::class, 'dailyReport'])->name('manager.reports.daily');
        Route::get('/manager/reports/monthly', [ManagerDashboardController::class, 'monthlyReport'])->name('manager.reports.monthly');
    });

    // Supervisor routes
    Route::middleware(['auth', 'supervisor'])->group(function () {
        Route::get('/supervisor/dashboard', [\App\Http\Controllers\SupervisorDashboardController::class, 'index'])->name('supervisor.dashboard');
        Route::get('/supervisor/active-sessions', [\App\Http\Controllers\PcSessionController::class, 'activeJson'])
            ->name('supervisor.sessions.active');
        Route::post('/supervisor/gamer-sessions/start', [ProfessionalGamerSessionController::class, 'startSession'])->name('supervisor.gamer-sessions.start');
        Route::post('/supervisor/gamer-sessions/end/{session}', [ProfessionalGamerSessionController::class, 'endSession'])->name('supervisor.gamer-sessions.end');
        Route::delete('/supervisor/gamer-sessions/cancel/{session}', [ProfessionalGamerSessionController::class, 'cancelSession'])->name('supervisor.gamer-sessions.cancel');
        Route::post('/supervisor/gamer-sessions/assign-pc/{session}', [ProfessionalGamerSessionController::class, 'assignPc'])->name('supervisor.gamer-sessions.assign-pc');
        Route::get('/supervisor/gamer-sessions/active/json', [ProfessionalGamerSessionController::class, 'activeJson'])->name('supervisor.gamer-sessions.json');
        
        // Network monitoring routes
        Route::get('/supervisor/network/status', [ProfessionalGamerSessionController::class, 'networkStatus'])->name('supervisor.network.status');
        Route::post('/supervisor/network/check-all', [ProfessionalGamerSessionController::class, 'checkAllPings'])->name('supervisor.network.check-all');
        Route::post('/supervisor/gamer-sessions/{session}/ping', [ProfessionalGamerSessionController::class, 'updatePing'])->name('supervisor.gamer-sessions.ping');

        // Pro Teams CRUD
        Route::get('/supervisor/pro-teams', [\App\Http\Controllers\ProTeamController::class, 'index'])->name('supervisor.pro-teams.index');
        Route::post('/supervisor/pro-teams', [\App\Http\Controllers\ProTeamController::class, 'store'])->name('supervisor.pro-teams.store');
        Route::put('/supervisor/pro-teams/{proTeam}', [\App\Http\Controllers\ProTeamController::class, 'update'])->name('supervisor.pro-teams.update');
        Route::delete('/supervisor/pro-teams/{proTeam}', [\App\Http\Controllers\ProTeamController::class, 'destroy'])->name('supervisor.pro-teams.destroy');

        // Happy Net Team - Pro Players
        Route::get('/supervisor/players', [\App\Http\Controllers\ProPlayerController::class, 'index'])->name('supervisor.players.index');
        Route::post('/supervisor/players', [\App\Http\Controllers\ProPlayerController::class, 'store'])->name('supervisor.players.store');
        Route::get('/supervisor/players/{player}', [\App\Http\Controllers\ProPlayerController::class, 'show'])->name('supervisor.players.show');
        Route::put('/supervisor/players/{player}', [\App\Http\Controllers\ProPlayerController::class, 'update'])->name('supervisor.players.update');
        Route::delete('/supervisor/players/{player}', [\App\Http\Controllers\ProPlayerController::class, 'destroy'])->name('supervisor.players.destroy');
        Route::get('/supervisor/api/players', [\App\Http\Controllers\ProPlayerController::class, 'getPlayers'])->name('supervisor.players.api');

        // Practice Schedules
        Route::get('/supervisor/schedules', [\App\Http\Controllers\PracticeScheduleController::class, 'index'])->name('supervisor.schedules.index');
        Route::post('/supervisor/schedules', [\App\Http\Controllers\PracticeScheduleController::class, 'store'])->name('supervisor.schedules.store');
        Route::get('/supervisor/schedules/{schedule}', [\App\Http\Controllers\PracticeScheduleController::class, 'show'])->name('supervisor.schedules.show');
        Route::put('/supervisor/schedules/{schedule}', [\App\Http\Controllers\PracticeScheduleController::class, 'update'])->name('supervisor.schedules.update');
        Route::patch('/supervisor/schedules/{schedule}/status', [\App\Http\Controllers\PracticeScheduleController::class, 'updateStatus'])->name('supervisor.schedules.status');
        Route::delete('/supervisor/schedules/{schedule}', [\App\Http\Controllers\PracticeScheduleController::class, 'destroy'])->name('supervisor.schedules.destroy');

        // Attendance Management
        Route::get('/supervisor/schedules/{schedule}/attendance', [\App\Http\Controllers\AttendanceController::class, 'index'])->name('supervisor.attendance.index');
        Route::put('/supervisor/attendance/{attendance}', [\App\Http\Controllers\AttendanceController::class, 'update'])->name('supervisor.attendance.update');
        Route::post('/supervisor/schedules/{schedule}/attendance/bulk', [\App\Http\Controllers\AttendanceController::class, 'bulkUpdate'])->name('supervisor.attendance.bulk');
        Route::post('/supervisor/schedules/{schedule}/attendance/mark-all-present', [\App\Http\Controllers\AttendanceController::class, 'markAllPresent'])->name('supervisor.attendance.mark-all');
        Route::post('/supervisor/attendance/{attendance}/check-in', [\App\Http\Controllers\AttendanceController::class, 'checkIn'])->name('supervisor.attendance.check-in');
        Route::post('/supervisor/attendance/{attendance}/check-out', [\App\Http\Controllers\AttendanceController::class, 'checkOut'])->name('supervisor.attendance.check-out');
        Route::get('/supervisor/attendance/report', [\App\Http\Controllers\AttendanceController::class, 'report'])->name('supervisor.attendance.report');
    });
});

// Public Team Portal (for players to view schedules)
Route::get('/team/happy-net', function () {
    return view('team-portal.index');
})->name('team.portal');
Route::get('/api/team/schedules', [\App\Http\Controllers\PracticeScheduleController::class, 'getUpcoming'])->name('team.schedules.api');