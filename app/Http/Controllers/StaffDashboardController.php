<?php

namespace App\Http\Controllers;

use App\Models\PcSession;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StaffDashboardController extends Controller
{
    public function index()
    {
        $activeSessions = PcSession::whereIn('status', ['active', 'pending', 'paused'])->get();
        $customerAccounts = User::where('role', 'customer')->get();
        $memberAccounts = User::where('email', 'like', '%@member.local')->get();

        $occupiedPcs = PcSession::whereIn('status', ['active', 'paused', 'pending'])
            ->pluck('pc_number')
            ->unique()
            ->all();

        // PCs ever assigned to café accounts (via sessions for those customers)
        $accountPcNumbers = PcSession::whereIn('customer_name', $customerAccounts->pluck('name'))
            ->pluck('pc_number')
            ->unique();

        // PCs that are free and can be assigned to accounts
        $availablePcsForAccounts = collect(range(1, 21))
            ->diff($occupiedPcs)
            ->values()
            ->all();

        // Walk-in PCs: any unit 1-21 that is not occupied
        $availablePcsForWalkin = collect(range(1, 21))
            ->diff($occupiedPcs)
            ->values()
            ->all();

        $customerSessions = PcSession::whereIn('status', ['active', 'paused'])
            ->whereIn('customer_name', $customerAccounts->pluck('name'))
            ->get()
            ->keyBy('customer_name');

        // Get available (unused) PCs - accounts created but no active session
        $availablePcs = collect();
        foreach ($customerAccounts as $account) {
            $session = $customerSessions[$account->name] ?? null;
            if (! $session) {
                // Find the last session for this customer to get their designated PC
                $lastSession = PcSession::where('customer_name', $account->name)
                    ->latest('id')
                    ->first();
                if ($lastSession) {
                    $availablePcs->push([
                        'account' => $account,
                        'pc_number' => $lastSession->pc_number,
                    ]);
                }
            }
        }

        return view('staff.dashboard', [
            'activeSessions' => $activeSessions,
            'customerAccounts' => $customerAccounts,
            'memberAccounts' => $memberAccounts,
            'availablePcsForAccounts' => $availablePcsForAccounts,
            'availablePcsForWalkin' => $availablePcsForWalkin,
            'customerSessions' => $customerSessions,
            'availablePcs' => $availablePcs,
        ]);
    }

    /**
     * Get current status of all active/pending sessions for real-time updates
     */
    public function getSessionsStatus()
    {
        $sessions = PcSession::whereIn('status', ['active', 'pending', 'paused'])
            ->get(['id', 'status', 'start_time', 'minutes_given', 'minutes_remaining', 'pc_number', 'customer_name']);

        return response()->json([
            'sessions' => $sessions->map(function ($session) {
                return [
                    'id' => $session->id,
                    'status' => $session->status,
                    'start_time' => $session->start_time?->toIso8601String(),
                    'minutes_given' => $session->minutes_given,
                    'minutes_remaining' => $session->minutes_remaining,
                    'pc_number' => $session->pc_number,
                    'customer_name' => $session->customer_name,
                ];
            }),
        ]);
    }

    public function storeCustomerAccount(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'display_name' => ['nullable', 'string', 'max:255'],
            'pc_number' => ['required', 'integer', 'min:1', 'max:21'],
        ]);

        $username = $validated['username'];
        $email = $username.'@customer.local';
        $name = $validated['display_name'] ?: $username;

        if (User::where('email', $email)->exists()) {
            return back()->withErrors(['username' => 'Username is already taken.'])->withInput();
        }

        if (User::where('name', $name)->exists()) {
            return back()->withErrors(['display_name' => 'Display name is already taken. Please choose another.'])->withInput();
        }

        $plainPassword = Str::random(8);

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($plainPassword),
            'role' => 'customer',
        ]);

        // Create a placeholder session so the PC is reserved for this account
        PcSession::create([
            'customer_name' => $user->name,
            'pc_number' => $validated['pc_number'],
            'amount_paid' => 0,
            'minutes_given' => 0,
            'minutes_remaining' => 0,
            'start_time' => null,
            'end_time' => null,
            'handled_by' => $request->user()->id,
            'status' => 'finished', // Finished so PC shows as available
        ]);

        $request->session()->flash('new_customer_credentials', [
            'username' => $username,
            'password' => $plainPassword,
            'pc_number' => $validated['pc_number'],
            'name' => $user->name,
        ]);

        return redirect()->route('staff.dashboard');
    }

    public function resetTempPassword(User $user)
    {
        if ($user->role !== 'customer') {
            return response()->json(['message' => 'Only customer accounts can be reset.'], 422);
        }

        $plainPassword = Str::random(8);
        $user->password = Hash::make($plainPassword);
        $user->save();

        $pcSession = PcSession::where('customer_name', $user->name)
            ->whereIn('status', ['active', 'paused'])
            ->latest('id')
            ->first();

        return response()->json([
            'username' => str_replace('@customer.local', '', $user->email),
            'password' => $plainPassword,
            'pc_number' => $pcSession?->pc_number,
        ]);
    }

    public function getSessionPassword(PcSession $pcSession)
    {
        // Generate or retrieve temporary password for the session
        $customer = User::where('name', $pcSession->customer_name)->first();
        
        if ($customer) {
            // Reset and return new password for customer account
            $plainPassword = Str::random(8);
            $customer->password = Hash::make($plainPassword);
            $customer->save();
            
            return response()->json([
                'name' => $pcSession->customer_name,
                'username' => str_replace('@customer.local', '', $customer->email),
                'password' => $plainPassword,
                'pc_number' => $pcSession->pc_number,
            ]);
        }
        
        // For walk-in sessions without an account
        $tempPassword = 'WALK' . strtoupper(Str::random(4));
        
        return response()->json([
            'name' => $pcSession->customer_name,
            'username' => 'walk-in',
            'password' => $tempPassword,
            'pc_number' => $pcSession->pc_number,
        ]);
    }
}
