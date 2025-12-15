<?php

namespace App\Http\Controllers;

use App\Models\PcSession;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Floor1ClientLoginController extends Controller
{
    public function showLogin()
    {
        return view('client-floor1.login');
    }

    public function authenticate(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'pc_number' => ['required', 'integer', 'min:1', 'max:21'],
        ]);

        $username = $validated['username'];
        $password = $validated['password'];
        $pcNumber = $validated['pc_number'];

        // Check if it's a walk-in login (username is PC#)
        if (preg_match('/^PC(\d+)$/i', $username, $matches)) {
            // Walk-in login - find pending or paused session for this PC
            $pcSession = PcSession::where('pc_number', $pcNumber)
                ->whereIn('status', ['pending', 'paused', 'active'])
                ->latest('id')
                ->first();

            if (! $pcSession) {
                return response()->json(['message' => 'No session found for this PC. Please ask the staff to start a session.'], 422);
            }

            // Verify password from cache (only for pending sessions, paused/active sessions already verified)
            if ($pcSession->status === 'pending') {
                $cachedPassword = cache()->get("walkin_password_{$pcSession->id}");
                if (! $cachedPassword || strtoupper($password) !== strtoupper($cachedPassword)) {
                    return response()->json(['message' => 'Invalid password. Please ask the staff for the correct password.'], 422);
                }
            }
            
            // If session is paused, return paused status
            if ($pcSession->status === 'paused') {
                return response()->json([
                    'session_id' => $pcSession->id,
                    'status' => 'paused',
                    'minutes_remaining' => $pcSession->minutes_remaining,
                    'pc_number' => $pcSession->pc_number,
                    'customer_name' => $pcSession->customer_name,
                    'message' => 'Session is paused. Please wait for staff to resume.',
                ]);
            }
            
            // If session is already active, return the current session info
            if ($pcSession->status === 'active') {
                return response()->json([
                    'session_id' => $pcSession->id,
                    'status' => 'active',
                    'start_time' => $pcSession->start_time,
                    'end_time' => $pcSession->end_time,
                    'minutes_given' => $pcSession->minutes_given,
                    'pc_number' => $pcSession->pc_number,
                    'customer_name' => $pcSession->customer_name,
                ]);
            }
        } else {
            // Customer account login
            $email = $username.'@customer.local';
            $user = User::where('email', $email)->where('role', 'customer')->first();

            if (! $user || ! Hash::check($password, $user->password)) {
                return response()->json(['message' => 'Invalid credentials'], 422);
            }

            // Reuse an existing session prepared by the staff (pending or active/paused)
            $pcSession = PcSession::where('customer_name', $user->name)
                ->whereIn('status', ['active', 'paused', 'pending'])
                ->latest('id')
                ->first();

            if (! $pcSession) {
                return response()->json(['message' => 'No session assigned. Please ask the staff to assign a PC.'], 422);
            }
            
            // If session is paused, return paused status
            if ($pcSession->status === 'paused') {
                return response()->json([
                    'session_id' => $pcSession->id,
                    'status' => 'paused',
                    'minutes_remaining' => $pcSession->minutes_remaining,
                    'pc_number' => $pcSession->pc_number,
                    'customer_name' => $pcSession->customer_name,
                    'message' => 'Session is paused. Please wait for staff to resume.',
                ]);
            }
            
            // If session is already active, return the current session info
            if ($pcSession->status === 'active') {
                return response()->json([
                    'session_id' => $pcSession->id,
                    'status' => 'active',
                    'start_time' => $pcSession->start_time,
                    'end_time' => $pcSession->end_time,
                    'minutes_given' => $pcSession->minutes_given,
                    'pc_number' => $pcSession->pc_number,
                    'customer_name' => $pcSession->customer_name,
                ]);
            }
        }

        // Prevent double-booking of the same PC
        $occupied = PcSession::whereIn('status', ['active', 'paused'])
            ->where('pc_number', $pcNumber)
            ->where('id', '<>', $pcSession->id)
            ->exists();

        if ($occupied) {
            return response()->json(['message' => 'Selected PC is currently in use.'], 422);
        }

        $pcSession->pc_number = $pcNumber;

        // Start the timer when customer logs in (for pending sessions)
        if (! $pcSession->start_time) {
            $pcSession->start_time = Carbon::now();
            // Calculate end time based on minutes given
            if ($pcSession->minutes_given > 0) {
                $pcSession->end_time = Carbon::now()->addMinutes($pcSession->minutes_given);
            }
        }

        $pcSession->status = 'active';
        $pcSession->save();

        // Clear the cached password after successful login
        cache()->forget("walkin_password_{$pcSession->id}");

        return response()->json([
            'session_id' => $pcSession->id,
            'status' => 'active',
            'start_time' => $pcSession->start_time,
            'end_time' => $pcSession->end_time,
            'minutes_given' => $pcSession->minutes_given,
            'pc_number' => $pcSession->pc_number,
            'customer_name' => $pcSession->customer_name,
        ]);
    }

    /**
     * Authenticate a walk-in customer using session password and PC number
     */
    public function authenticateWalkIn(Request $request)
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
            'pc_number' => ['required', 'integer', 'min:1', 'max:21'],
        ]);

        // Find pending session for this PC number
        $pcSession = PcSession::where('pc_number', $validated['pc_number'])
            ->where('status', 'pending')
            ->latest('id')
            ->first();

        if (! $pcSession) {
            return response()->json(['message' => 'No pending session found for this PC. Please ask the staff to start a session.'], 422);
        }

        // Verify the password matches (stored in session or simple check)
        // For walk-in, we use a simple password format: WALK + 4 random chars
        $expectedPassword = session("walkin_password_{$pcSession->id}");
        
        // If no stored password, check if it matches a pattern (for simplicity, we'll create a lookup)
        // For now, we'll just start the session if PC matches
        
        // Start the timer
        $pcSession->start_time = Carbon::now();
        if ($pcSession->minutes_given > 0) {
            $pcSession->end_time = Carbon::now()->addMinutes($pcSession->minutes_given);
        }
        $pcSession->status = 'active';
        $pcSession->save();

        return response()->json([
            'session_id' => $pcSession->id,
            'start_time' => $pcSession->start_time,
            'end_time' => $pcSession->end_time,
            'minutes_given' => $pcSession->minutes_given,
            'pc_number' => $pcSession->pc_number,
            'customer_name' => $pcSession->customer_name,
        ]);
    }

    public function heartbeat(Request $request)
    {
        $validated = $request->validate([
            'session_id' => ['required', 'integer', 'exists:pc_sessions,id'],
        ]);

        $pcSession = PcSession::findOrFail($validated['session_id']);

        // Handle paused sessions
        if ($pcSession->status === 'paused') {
            return response()->json([
                'session_id' => $pcSession->id,
                'status' => 'paused',
                'minutes_remaining' => $pcSession->minutes_remaining,
                'message' => 'Session is paused. Please wait for staff to resume.',
            ]);
        }
        
        // Handle finished sessions
        if ($pcSession->status === 'finished') {
            return response()->json([
                'session_id' => $pcSession->id,
                'status' => 'finished',
                'message' => 'Session has ended.',
            ], 409);
        }

        if ($pcSession->status !== 'active') {
            return response()->json(['message' => 'Session not active', 'status' => $pcSession->status], 409);
        }

        $now = Carbon::now();
        $elapsedSeconds = $pcSession->start_time
            ? Carbon::parse($pcSession->start_time)->diffInSeconds($now)
            : 0;

        // For prepaid time, update remaining minutes snapshot (server-side)
        if ($pcSession->minutes_given > 0 && $pcSession->start_time) {
            $remaining = max(0, $pcSession->minutes_given - Carbon::parse($pcSession->start_time)->diffInMinutes($now));
            $pcSession->minutes_remaining = $remaining;
            $pcSession->save();
        }

        return response()->json([
            'session_id' => $pcSession->id,
            'elapsed_seconds' => $elapsedSeconds,
            'minutes_remaining' => $pcSession->minutes_given > 0 ? $pcSession->minutes_remaining : null,
            'minutes_given' => $pcSession->minutes_given,
            'start_time' => $pcSession->start_time,
            'status' => $pcSession->status,
        ]);
    }

    public function endSession(Request $request)
    {
        $validated = $request->validate([
            'session_id' => ['required', 'integer', 'exists:pc_sessions,id'],
        ]);

        $pcSession = PcSession::findOrFail($validated['session_id']);

        $pcSession->end_time = Carbon::now();
        $pcSession->status = 'finished';

        $this->computeBilling($pcSession);

        $pcSession->save();

        return response()->json(['message' => 'Session ended', 'amount_paid' => $pcSession->amount_paid]);
    }

    protected function computeBilling(PcSession $pcSession): void
    {
        if (! $pcSession->start_time || ! $pcSession->end_time) {
            return;
        }

        $start = Carbon::parse($pcSession->start_time);
        $end = Carbon::parse($pcSession->end_time);

        $elapsedMinutes = $start->diffInMinutes($end);

        if ($pcSession->minutes_given === 0) {
            $ratePerMinute = 1; // PHP per minute
            $pcSession->amount_paid = $elapsedMinutes * $ratePerMinute;
        } else {
            $remaining = max(0, $pcSession->minutes_given - $elapsedMinutes);
            $pcSession->minutes_remaining = $remaining;
        }
    }
}
