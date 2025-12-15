<?php

namespace App\Http\Controllers;

use App\Models\ProPlayer;
use App\Models\ProfessionalGamerSession;
use App\Models\PracticeAttendance;
use App\Models\PracticeSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;

class Floor2ProClientLoginController extends Controller
{
    /**
     * Show the Floor 2 login page for pro players
     */
    public function showLogin()
    {
        return view('client-floor2.login');
    }

    /**
     * Authenticate player using gamer_tag from pro_players table
     */
    public function authenticate(Request $request)
    {
        $validated = $request->validate([
            'gamer_tag' => ['required', 'string'],
            'pc_number' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        // Find player by gamer_tag in pro_players table
        $player = ProPlayer::where('gamer_tag', $validated['gamer_tag'])
            ->where('status', 'active')
            ->first();

        if (!$player) {
            return response()->json([
                'message' => 'Player not found or inactive. Please contact the supervisor.'
            ], 422);
        }

        // Check if player already has an active session
        $activeSession = ProfessionalGamerSession::where('status', 'active')
            ->where('gamer_tag', $player->gamer_tag)
            ->first();

        if ($activeSession) {
            return response()->json([
                'message' => 'You already have an active session on PC ' . $activeSession->pc_number . '. Please logout first.'
            ], 422);
        }

        // Check for pending session created by supervisor
        $pendingSession = ProfessionalGamerSession::where('status', 'pending')
            ->where('gamer_tag', $player->gamer_tag)
            ->where('pc_number', $validated['pc_number'])
            ->first();

        if ($pendingSession) {
            // Activate the pending session
            $pendingSession->update([
                'start_time' => Carbon::now(),
                'status' => 'active',
            ]);
            $session = $pendingSession;
        } else {
            // No pending session - check if PC is available
            $occupied = ProfessionalGamerSession::whereIn('status', ['active', 'pending'])
                ->where('pc_number', $validated['pc_number'])
                ->exists();

            if ($occupied) {
                // Check if there's a pending session for this player on a different PC
                $playerPending = ProfessionalGamerSession::where('status', 'pending')
                    ->where('gamer_tag', $player->gamer_tag)
                    ->first();
                
                if ($playerPending) {
                    return response()->json([
                        'message' => 'You have a pending session on PC ' . $playerPending->pc_number . '. Please use that PC or ask the supervisor to reassign.'
                    ], 422);
                }

                return response()->json([
                    'message' => 'PC ' . $validated['pc_number'] . ' is currently in use or reserved. Please select another PC.'
                ], 422);
            }

            // No pending session exists - player can login directly (self-service mode)
            $session = ProfessionalGamerSession::create([
                'gamer_name' => $player->gamer_name,
                'gamer_tag' => $player->gamer_tag,
                'team_id' => 1, // Happy Net Team (default)
                'pc_number' => $validated['pc_number'],
                'ip_address' => $request->ip(),
                'start_time' => Carbon::now(),
                'status' => 'active',
            ]);
        }

        // Update IP address if session was pending
        if ($pendingSession) {
            $session->update(['ip_address' => $request->ip()]);
        }

        // Auto mark attendance if there's a practice schedule happening now
        $this->autoMarkAttendance($player, $validated['pc_number']);

        return response()->json([
            'session_id' => $session->id,
            'start_time' => $session->start_time,
            'pc_number' => $session->pc_number,
            'gamer_name' => $player->gamer_name,
            'gamer_tag' => $player->gamer_tag,
            'role' => $player->role,
            'team_name' => ProPlayer::TEAM_NAME,
            'game_name' => ProPlayer::GAME_NAME,
        ]);
    }

    /**
     * Auto mark attendance for ongoing practice schedules
     */
    private function autoMarkAttendance(ProPlayer $player, int $pcNumber): void
    {
        $now = Carbon::now();

        // Find ongoing or today's scheduled practice
        $schedule = PracticeSchedule::where('status', 'ongoing')
            ->orWhere(function ($query) use ($now) {
                $query->where('scheduled_date', $now->toDateString())
                    ->where('status', 'scheduled')
                    ->whereTime('start_time', '<=', $now->addMinutes(15)->toTimeString())
                    ->whereTime('end_time', '>=', $now->subMinutes(15)->toTimeString());
            })
            ->first();

        if ($schedule) {
            // Find or create attendance record
            $attendance = PracticeAttendance::firstOrCreate(
                [
                    'schedule_id' => $schedule->id,
                    'player_id' => $player->id,
                ],
                [
                    'status' => 'pending',
                ]
            );

            // Auto check-in
            if ($attendance->status === 'pending') {
                $attendance->update([
                    'status' => $now->gt(Carbon::parse($schedule->start_time)->addMinutes(10)) ? 'late' : 'present',
                    'check_in_time' => $now,
                    'notes' => 'Auto checked-in from PC ' . $pcNumber,
                ]);
            }
        }
    }

    /**
     * Heartbeat to keep session alive, track time, and report ping latency
     */
    public function heartbeat(Request $request)
    {
        $validated = $request->validate([
            'session_id' => ['required', 'integer', 'exists:professional_gamers_sessions,id'],
            'ping_latency' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $session = ProfessionalGamerSession::findOrFail($validated['session_id']);

        if ($session->status !== 'active') {
            return response()->json(['message' => 'Session not active'], 409);
        }

        // Update IP and ping latency if provided
        $updateData = ['ip_address' => $request->ip()];
        if (isset($validated['ping_latency'])) {
            $updateData['ping_latency'] = $validated['ping_latency'];
            $updateData['last_ping_at'] = now();
        }
        $session->update($updateData);

        $now = Carbon::now();
        $elapsedSeconds = $session->start_time
            ? Carbon::parse($session->start_time)->diffInSeconds($now)
            : 0;

        return response()->json([
            'session_id' => $session->id,
            'elapsed_seconds' => $elapsedSeconds,
            'status' => $session->status,
        ]);
    }

    /**
     * End/logout the session
     */
    public function endSession(Request $request)
    {
        $validated = $request->validate([
            'session_id' => ['required', 'integer', 'exists:professional_gamers_sessions,id'],
        ]);

        $session = ProfessionalGamerSession::findOrFail($validated['session_id']);

        if ($session->status !== 'active') {
            return response()->json(['message' => 'Session already ended'], 409);
        }

        $session->update([
            'status' => 'finished',
            'end_time' => Carbon::now(),
        ]);

        // Auto check-out from attendance
        $player = ProPlayer::where('gamer_tag', $session->gamer_tag)->first();
        if ($player) {
            $this->autoCheckOut($player);
        }

        return response()->json([
            'message' => 'Session ended successfully',
            'session_id' => $session->id,
            'end_time' => $session->end_time,
        ]);
    }

    /**
     * Auto check-out from attendance when logging out
     */
    private function autoCheckOut(ProPlayer $player): void
    {
        $now = Carbon::now();

        // Find today's attendance that hasn't been checked out
        $attendance = PracticeAttendance::whereHas('schedule', function ($query) use ($now) {
                $query->where('scheduled_date', $now->toDateString())
                    ->whereIn('status', ['ongoing', 'scheduled']);
            })
            ->where('player_id', $player->id)
            ->whereNotNull('check_in_time')
            ->whereNull('check_out_time')
            ->first();

        if ($attendance) {
            $attendance->update([
                'check_out_time' => $now,
            ]);
        }
    }
}
