<?php

namespace App\Http\Controllers;

use App\Models\ProfessionalGamerSession;
use App\Models\ProPlayer;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProfessionalGamerSessionController extends Controller
{
    public function startSession(Request $request)
    {
        // Check if player_id is provided (new flow with registered players)
        if ($request->filled('player_id')) {
            $validated = $request->validate([
                'player_id' => ['required', 'integer', 'exists:pro_players,id'],
                'pc_number' => ['required', 'integer', 'min:1', 'max:10'],
            ]);

            $player = ProPlayer::findOrFail($validated['player_id']);

            // Check if PC is already in use or reserved
            $occupied = ProfessionalGamerSession::whereIn('status', ['active', 'pending'])
                ->where('pc_number', $validated['pc_number'])
                ->exists();

            if ($occupied) {
                return back()->withErrors(['pc_number' => 'PC ' . $validated['pc_number'] . ' is already in use or reserved.']);
            }

            // Check if player already has active or pending session
            $existingSession = ProfessionalGamerSession::whereIn('status', ['active', 'pending'])
                ->where('gamer_tag', $player->gamer_tag)
                ->first();

            if ($existingSession) {
                $statusText = $existingSession->status === 'pending' ? 'a pending session' : 'an active session';
                return back()->withErrors(['player_id' => 'This player already has ' . $statusText . ' on PC ' . $existingSession->pc_number]);
            }

            // Create pending session - waiting for player to login on Floor 2
            ProfessionalGamerSession::create([
                'gamer_name' => $player->gamer_name,
                'gamer_tag' => $player->gamer_tag,
                'team_id' => 1, // Happy Net Team
                'pc_number' => $validated['pc_number'],
                'start_time' => null, // Will be set when player logs in
                'end_time' => null,
                'handled_by' => $request->user()->id,
                'status' => 'pending', // Waiting for player login
            ]);

            return back()->with('success', 'Session created for ' . $player->gamer_name . '. Waiting for player to login on PC ' . $validated['pc_number'] . '.');
        }

        // Legacy flow (manual entry)
        $validated = $request->validate([
            'gamer_name' => ['required', 'string', 'max:255'],
            'gamer_tag' => ['nullable', 'string', 'max:255'],
            'team_id' => ['required', 'integer', 'exists:pro_team,id'],
            'pc_number' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        ProfessionalGamerSession::create([
            'gamer_name' => $validated['gamer_name'],
            'gamer_tag' => $validated['gamer_tag'] ?? null,
            'team_id' => $validated['team_id'],
            'pc_number' => $validated['pc_number'],
            'start_time' => Carbon::now(),
            'end_time' => null,
            'handled_by' => $request->user()->id,
            'status' => 'active',
        ]);

        return back();
    }

    public function endSession(ProfessionalGamerSession $session)
    {
        $session->end_time = Carbon::now();
        $session->status = 'finished';
        $session->save();

        return back();
    }

    public function cancelSession(ProfessionalGamerSession $session)
    {
        // Only allow cancelling pending sessions
        if ($session->status !== 'pending') {
            return back()->with('error', 'Only pending sessions can be cancelled.');
        }

        $session->delete();

        return back()->with('success', 'Pending session cancelled.');
    }

    public function assignPc(Request $request, ProfessionalGamerSession $session)
    {
        $validated = $request->validate([
            'pc_number' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $session->pc_number = $validated['pc_number'];
        $session->save();

        return back();
    }

    public function activeJson()
    {
        $sessions = ProfessionalGamerSession::whereIn('status', ['active', 'pending'])
            ->orderBy('pc_number')
            ->get([
                'id',
                'gamer_name',
                'gamer_tag',
                'team_id',
                'pc_number',
                'ip_address',
                'ping_latency',
                'last_ping_at',
                'start_time',
                'end_time',
                'status',
                'created_at',
            ]);

        return response()->json([
            'sessions' => $sessions,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Update ping latency for a session (called from client PC)
     */
    public function updatePing(Request $request, ProfessionalGamerSession $session)
    {
        $validated = $request->validate([
            'ping_latency' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $session->update([
            'ip_address' => $request->ip(),
            'ping_latency' => $validated['ping_latency'],
            'last_ping_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Server-side ping check for all active sessions
     */
    public function checkAllPings()
    {
        $activeSessions = ProfessionalGamerSession::where('status', 'active')
            ->whereNotNull('ip_address')
            ->get();

        $results = [];
        foreach ($activeSessions as $session) {
            $ping = $this->pingHost($session->ip_address);
            if ($ping !== null) {
                $session->update([
                    'ping_latency' => $ping,
                    'last_ping_at' => now(),
                ]);
            }
            $results[] = [
                'pc_number' => $session->pc_number,
                'ip_address' => $session->ip_address,
                'ping_latency' => $ping,
            ];
        }

        return response()->json([
            'results' => $results,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Ping a host and return latency in milliseconds
     */
    private function pingHost(string $host): ?int
    {
        // Windows ping command
        $output = [];
        $result = null;
        
        // Execute ping with 1 packet, 1000ms timeout
        exec("ping -n 1 -w 1000 {$host}", $output, $result);
        
        if ($result !== 0) {
            return null; // Host unreachable
        }

        // Parse Windows ping output for time
        foreach ($output as $line) {
            if (preg_match('/time[=<](\d+)ms/i', $line, $matches)) {
                return (int) $matches[1];
            }
        }

        return null;
    }

    /**
     * Get network status for all PCs (active sessions)
     */
    public function networkStatus()
    {
        $sessions = ProfessionalGamerSession::where('status', 'active')
            ->orderBy('pc_number')
            ->get();

        $networkData = $sessions->map(function ($session) {
            $lastPingAgo = $session->last_ping_at 
                ? $session->last_ping_at->diffForHumans() 
                : 'Never';

            return [
                'id' => $session->id,
                'pc_number' => $session->pc_number,
                'gamer_name' => $session->gamer_name,
                'gamer_tag' => $session->gamer_tag,
                'ip_address' => $session->ip_address ?? 'Not connected',
                'ping_latency' => $session->ping_latency,
                'ping_status' => $session->ping_status,
                'last_ping_at' => $lastPingAgo,
            ];
        });

        return response()->json([
            'network' => $networkData,
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
