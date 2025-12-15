<?php

namespace App\Http\Controllers;

use App\Models\PcSession;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PcSessionController extends Controller
{
    public function index()
    {
        $activeSessions = PcSession::where('status', 'active')->get();
        $pausedSessions = PcSession::where('status', 'paused')->get();
        $finishedSessions = PcSession::where('status', 'finished')->latest('end_time')->limit(20)->get();
        $customerAccounts = User::where('role', 'customer')->get();

        $occupiedPcs = PcSession::whereIn('status', ['active', 'paused'])
            ->pluck('pc_number')
            ->unique()
            ->all();

        $accountPcNumbers = PcSession::whereIn('customer_name', $customerAccounts->pluck('name'))
            ->pluck('pc_number')
            ->unique();

        $availablePcsForAccounts = collect(range(1, 21))
            ->diff($occupiedPcs)
            ->values()
            ->all();

        $availablePcsForWalkin = collect(range(1, 21))
            ->diff($occupiedPcs)
            ->values()
            ->all();

        $customerSessions = PcSession::whereIn('status', ['active', 'paused'])
            ->whereIn('customer_name', $customerAccounts->pluck('name'))
            ->get()
            ->keyBy('customer_name');

        return view('staff.dashboard', [
            'activeSessions' => $activeSessions,
            'customerAccounts' => $customerAccounts,
            'pausedSessions' => $pausedSessions,
            'finishedSessions' => $finishedSessions,
            'availablePcsForAccounts' => $availablePcsForAccounts,
            'availablePcsForWalkin' => $availablePcsForWalkin,
            'customerSessions' => $customerSessions,
        ]);
    }

    public function createForWalkIn(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'pc_number' => ['required', 'integer', 'min:1', 'max:21'],
            'amount_paid' => ['required', 'integer', 'in:100,200'],
        ]);

        // Prevent double-booking: PC must not be active or paused
        $occupied = PcSession::whereIn('status', ['active', 'paused'])
            ->where('pc_number', $validated['pc_number'])
            ->exists();

        if ($occupied) {
            return back()->withErrors(['pc_number' => 'Selected PC is currently in use.'])->withInput();
        }

        $amount = (int) $validated['amount_paid'];

        // Compute minutes based on amount
        $minutesGiven = 0;
        if ($amount === 100) {
            $minutesGiven = 120; // 2 hours
        } elseif ($amount === 200) {
            $minutesGiven = 240; // 4 hours
        } else {
            return back()->withErrors(['amount_paid' => 'Invalid rate selected.'])->withInput();
        }

        // Session created as 'pending' - timer starts when customer logs in on client PC
        $session = PcSession::create([
            'customer_name' => $validated['customer_name'],
            'pc_number' => $validated['pc_number'],
            'amount_paid' => $amount,
            'minutes_given' => $minutesGiven,
            'minutes_remaining' => $minutesGiven,
            'start_time' => null,  // Will be set when customer logs in
            'end_time' => null,    // Will be calculated when customer logs in
            'handled_by' => $request->user()->id,
            'status' => 'pending', // Pending until customer logs in
        ]);

        $billingSummary = [
            'amount_paid' => $amount,
            'hours' => $minutesGiven / 60,
            'start_time' => 'Waiting for login',
            'end_time' => 'Waiting for login',
            'pc_number' => $validated['pc_number'],
            'staff_name' => $request->user()->name,
            'session_id' => $session->id,
            'customer_name' => $validated['customer_name'],
        ];

        return redirect()->route('staff.dashboard')->with('billing_summary', $billingSummary);
    }

    public function createForCustomer(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'pc_number' => ['required', 'integer', 'min:1', 'max:21'],
            'amount_paid' => ['nullable', 'numeric', 'min:0'],
            'minutes_purchased' => ['nullable', 'integer', 'min:0'],
            'is_open_time' => ['nullable', 'boolean'],
        ]);

        $user = User::findOrFail($validated['user_id']);
        $isOpenTime = $request->boolean('is_open_time');

        $minutesGiven = $isOpenTime ? 0 : ($validated['minutes_purchased'] ?? 0);

        PcSession::create([
            'customer_name' => $user->name,
            'pc_number' => $validated['pc_number'],
            'amount_paid' => $validated['amount_paid'] ?? 0,
            'minutes_given' => $minutesGiven,
            'minutes_remaining' => $minutesGiven,
            'start_time' => null,
            'end_time' => null,
            'handled_by' => $request->user()->id,
            'status' => 'active',
        ]);

        return redirect()->route('manager.pc-sessions');
    }

    public function startSession(PcSession $pcSession)
    {
        if (! $pcSession->start_time) {
            $pcSession->start_time = Carbon::now();
        }

        $pcSession->status = 'active';
        $pcSession->save();

        return back();
    }

    public function endSession(PcSession $pcSession)
    {
        $pcSession->end_time = Carbon::now();
        $pcSession->status = 'finished';

        $this->computeBilling($pcSession);

        $pcSession->save();

        return back();
    }

    public function pauseSession(PcSession $pcSession)
    {
        $pcSession->status = 'paused';

        if ($pcSession->minutes_given > 0 && $pcSession->start_time) {
            $elapsedMinutes = $pcSession->start_time
                ? Carbon::parse($pcSession->start_time)->diffInMinutes(Carbon::now())
                : 0;

            $remaining = max(0, $pcSession->minutes_given - $elapsedMinutes);
            $pcSession->minutes_remaining = $remaining;
        }

        $pcSession->save();

        return back();
    }

    public function resumeSession(PcSession $pcSession)
    {
        if ($pcSession->status !== 'paused') {
            return back()->withErrors(['session' => 'Session is not paused.']);
        }

        // Reset start_time to now, and set minutes_given to minutes_remaining
        // This way the timer continues from where it was paused
        $pcSession->start_time = Carbon::now();
        $pcSession->minutes_given = $pcSession->minutes_remaining;
        $pcSession->end_time = Carbon::now()->addMinutes($pcSession->minutes_remaining);
        $pcSession->status = 'active';
        $pcSession->save();

        return back();
    }

    public function assignPc(Request $request, PcSession $pcSession)
    {
        $validated = $request->validate([
            'pc_number' => ['required', 'integer', 'min:1'],
        ]);

        $pcSession->pc_number = $validated['pc_number'];
        $pcSession->save();

        return back();
    }

    public function activeJson()
    {
        $sessions = PcSession::where('status', 'Active')
            ->orderByDesc('id')
            ->get();
        return response()->json($sessions);
    }

    public function receipt(PcSession $pcSession)
    {
        $handledBy = User::find($pcSession->handled_by);

        $start = $pcSession->start_time ? Carbon::parse($pcSession->start_time) : null;
        $end = $pcSession->end_time ? Carbon::parse($pcSession->end_time) : null;

        $minutesGiven = (int) $pcSession->minutes_given;
        $minutesRemaining = (int) $pcSession->minutes_remaining;
        $elapsedMinutes = $start && $end ? $start->diffInMinutes($end) : null;

        return view('staff.receipt', [
            'session' => $pcSession,
            'handledBy' => $handledBy,
            'start' => $start,
            'end' => $end,
            'minutesGiven' => $minutesGiven,
            'minutesRemaining' => $minutesRemaining,
            'elapsedMinutes' => $elapsedMinutes,
        ]);
    }

    public function sessionPassword(PcSession $pcSession)
    {
        // Find customer account if exists
        $customer = User::where('name', $pcSession->customer_name)->first();
        
        if ($customer && $customer->role === 'customer') {
            // Generate new temporary password for customer account
            $plainPassword = Str::upper(Str::random(6));
            $customer->password = Hash::make($plainPassword);
            $customer->save();
            
            return response()->json([
                'name' => $pcSession->customer_name,
                'username' => str_replace('@customer.local', '', $customer->email),
                'password' => $plainPassword,
                'pc_number' => $pcSession->pc_number,
            ]);
        }
        
        // For walk-in sessions, use PC number as username and generate password
        $username = 'PC' . $pcSession->pc_number;
        $tempPassword = Str::upper(Str::random(6));
        
        // Store the password hash in session for verification on client login
        // We'll use a simple file-based or cache approach
        cache()->put("walkin_password_{$pcSession->id}", $tempPassword, now()->addHours(12));
        
        return response()->json([
            'name' => $pcSession->customer_name,
            'username' => $username,
            'password' => $tempPassword,
            'pc_number' => $pcSession->pc_number,
        ]);
    }

    public function computeBilling(PcSession $pcSession)
    {
        if (! $pcSession->start_time || ! $pcSession->end_time) {
            return;
        }

        $start = Carbon::parse($pcSession->start_time);
        $end = Carbon::parse($pcSession->end_time);

        $elapsedMinutes = $start->diffInMinutes($end);

        if ($pcSession->minutes_given === 0) {
            // Open time billing based on elapsed time using a flat rate per minute
            $ratePerMinute = 1; // PHP per minute; adjust as needed
            $pcSession->amount_paid = $elapsedMinutes * $ratePerMinute;
        } else {
            // Prepaid time: just update remaining minutes based on elapsed
            $remaining = max(0, $pcSession->minutes_given - $elapsedMinutes);
            $pcSession->minutes_remaining = $remaining;
        }
    }
}
