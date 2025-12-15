<x-layouts.app :title="__('Staff Dashboard')">
    <div class="grid gap-4 md:grid-cols-2" data-page="staff-dashboard" data-dashboard="staff">
        <!-- Left: Walk-in Billing -->
        <div class="space-y-4 p-4 rounded-xl border border-neutral-200 dark:border-neutral-700">
            <h2 class="text-lg font-semibold">Walk-in Billing</h2>

            <form id="walkin-billing-form" method="POST" action="{{ route('staff.pc-session.walk-in') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-medium">Customer Name</label>
                    <input name="customer_name" class="w-full rounded border px-2 py-1 text-sm dark:bg-neutral-800 dark:border-neutral-600" required>
                </div>
                <div>   
                    <label class="block text-xs font-medium">Amount Paid (₱)</label>
                    <select name="amount_paid" id="amount-paid-select" class="w-full rounded border border-neutral-300 bg-white px-2 py-1 text-sm dark:bg-neutral-800 dark:border-neutral-600 dark:text-white" required>
                        <option value="" disabled selected>Select amount</option>
                        <option value="100">₱100 – 2 hours</option>
                        <option value="200">₱200 – 4 hours</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium">Available PC</label>
                    <select name="pc_number" class="w-full rounded border border-neutral-300 bg-white px-2 py-1 text-sm dark:bg-neutral-800 dark:border-neutral-600 dark:text-white" required>
                        @if(empty($availablePcsForWalkin ?? []))
                            <option value="" disabled selected>No PCs available</option>
                        @else
                            <option value="" disabled selected>Select PC</option>
                            @foreach($availablePcsForWalkin as $pc)
                                <option value="{{ $pc }}">PC {{ $pc }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <button type="submit" class="w-full rounded bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700 transition">
                    Start Session
                </button>
            </form>

            @if(session('billing_summary'))
                @php $summary = session('billing_summary'); @endphp
                <div class="mt-4 rounded border border-emerald-300 bg-emerald-50 p-3 text-xs space-y-1 dark:bg-emerald-900/20 dark:border-emerald-600 dark:text-emerald-200">
                    <h3 class="text-sm font-semibold mb-2 text-emerald-800 dark:text-emerald-300">✓ Session Started</h3>
                    <div>Customer: {{ $summary['customer_name'] ?? 'N/A' }}</div>
                    <div>Amount paid: ₱{{ $summary['amount_paid'] }}</div>
                    <div>Total hours: {{ number_format($summary['hours'], 1) }} hrs</div>
                    <div>PC number: PC {{ $summary['pc_number'] }}</div>
                    <div>Start: {{ $summary['start_time'] }}</div>
                    <div>End: {{ $summary['end_time'] }}</div>
                    <div class="mt-3 pt-2 border-t border-emerald-200 dark:border-emerald-700">
                        <a href="{{ route('staff.pc-session.receipt', ['pcSession' => $summary['session_id']]) }}" 
                           class="inline-flex items-center gap-1 rounded bg-neutral-800 px-4 py-2 text-xs font-semibold text-white hover:bg-neutral-700 transition"
                           target="_blank">
                            🖨️ Print Receipt
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Right: Active PC Sessions -->
        <div class="space-y-4 p-4 rounded-xl border border-neutral-200 dark:border-neutral-700">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold">Active PC Sessions</h2>
                <span class="text-[11px] text-neutral-500" id="last-updated-staff">Updated now</span>
            </div>
            <div class="space-y-2 text-xs max-h-[36rem] overflow-y-auto" id="staff-active-list">
                @forelse($activeSessions as $session)
                    <div 
                        class="rounded border px-3 py-2 cursor-pointer hover:border-blue-500 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition 
                            {{ $session->status === 'pending' ? 'border-amber-300 bg-amber-50 dark:bg-amber-900/20 dark:border-amber-600' : '' }}
                            {{ $session->status === 'paused' ? 'border-yellow-400 bg-yellow-50 dark:bg-yellow-900/20 dark:border-yellow-600' : '' }}"
                        data-session-card
                        data-session-id="{{ $session->id }}"
                        data-session-status="{{ $session->status }}"
                        data-customer-name="{{ $session->customer_name }}"
                        data-pc-number="{{ $session->pc_number }}"
                        data-minutes-given="{{ $session->minutes_given }}"
                        data-minutes-remaining="{{ $session->minutes_remaining }}"
                        data-start-time="{{ $session->start_time ? \Carbon\Carbon::parse($session->start_time)->toIso8601String() : '' }}"
                        data-amount-paid="{{ $session->amount_paid }}"
                    >
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-sm">PC {{ $session->pc_number }}</span>
                            @if($session->status === 'pending')
                                <span class="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-700 dark:bg-amber-900 dark:text-amber-300">
                                    Pending Login
                                </span>
                            @elseif($session->status === 'paused')
                                <span class="inline-flex items-center rounded-full bg-yellow-100 px-2 py-0.5 text-[10px] font-semibold text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300">
                                    ⏸ Paused
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 dark:bg-emerald-900 dark:text-emerald-300">
                                    Active
                                </span>
                            @endif
                        </div>
                        <div class="mt-1">
                            <span class="font-medium">{{ $session->customer_name }}</span>
                        </div>
                        <div class="flex justify-between mt-1 text-neutral-500">
                            <span>₱{{ number_format($session->amount_paid) }}</span>
                            @if($session->status === 'pending')
                                <span class="text-amber-600 dark:text-amber-400">Waiting...</span>
                            @elseif($session->status === 'paused')
                                <span class="text-yellow-600 dark:text-yellow-400">Paused</span>
                            @else
                                <span data-elapsed data-start="{{ $session->start_time ? \Carbon\Carbon::parse($session->start_time)->toIso8601String() : '' }}">--:--:--</span>
                            @endif
                        </div>
                        @if($session->status === 'active' && $session->minutes_given > 0)
                            <div class="flex justify-between mt-1 text-neutral-500">
                                <span class="text-[10px]">Remaining:</span>
                                <span class="font-mono text-blue-600 dark:text-blue-400" data-remaining data-start="{{ $session->start_time ? \Carbon\Carbon::parse($session->start_time)->toIso8601String() : '' }}" data-minutes="{{ $session->minutes_given }}">--:--:--</span>
                            </div>
                        @elseif($session->status === 'paused' && $session->minutes_remaining > 0)
                            <div class="flex justify-between mt-1 text-neutral-500">
                                <span class="text-[10px]">Remaining (paused):</span>
                                <span class="font-mono text-yellow-600 dark:text-yellow-400">{{ sprintf('%02d:%02d:%02d', floor($session->minutes_remaining / 60), $session->minutes_remaining % 60, 0) }}</span>
                            </div>
                        @endif
                        <div class="flex gap-1 mt-2">
                            @if($session->status === 'active')
                                <form method="POST" action="{{ route('staff.pc-session.pause', $session) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="rounded bg-yellow-500 px-2 py-0.5 text-[10px] text-white hover:bg-yellow-600">Pause</button>
                                </form>
                            @elseif($session->status === 'paused')
                                <form method="POST" action="{{ route('staff.pc-session.resume', $session) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="rounded bg-emerald-500 px-2 py-0.5 text-[10px] text-white hover:bg-emerald-600">Resume</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('staff.pc-session.end', $session) }}" class="inline">
                                @csrf
                                <button type="submit" class="rounded bg-red-600 px-2 py-0.5 text-[10px] text-white hover:bg-red-700">{{ $session->status === 'pending' ? 'Cancel' : 'End' }}</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-neutral-500 text-center py-4">No active sessions.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Session Details Modal -->
    <div id="session-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-5 shadow-2xl dark:bg-neutral-900">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-blue-500">Session Details</p>
                    <h3 class="text-lg font-semibold text-neutral-900 dark:text-white" id="session-modal-customer">Customer</h3>
                </div>
                <button type="button" id="session-modal-close" class="rounded-full p-2 text-neutral-500 hover:bg-neutral-100 dark:hover:bg-neutral-800">
                    ✕
                </button>
            </div>
            <div class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-neutral-500">Status</span>
                    <span class="font-semibold" id="session-modal-status">—</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-neutral-500">PC Number</span>
                    <span class="font-semibold" id="session-modal-pc">—</span>
                </div>
                
                <!-- Login Credentials Section -->
                <div class="mt-3 pt-3 border-t border-neutral-200 dark:border-neutral-700" id="session-modal-credentials">
                    <p class="text-xs font-semibold text-neutral-600 dark:text-neutral-300 mb-2">Customer Login Credentials</p>
                    <div class="rounded-lg bg-neutral-100 dark:bg-neutral-800 p-3 space-y-2">
                        <div class="flex justify-between items-center">
                            <span class="text-neutral-500 text-xs">Username</span>
                            <span class="font-mono font-semibold text-neutral-900 dark:text-white" id="session-modal-username">Loading...</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-neutral-500 text-xs">Temp Password</span>
                            <span class="font-mono font-bold text-emerald-600 dark:text-emerald-400 text-lg tracking-wider" id="session-modal-password">Loading...</span>
                        </div>
                    </div>
                    <p class="text-[10px] text-amber-600 dark:text-amber-400 mt-2">⚠️ Give these credentials to the customer. Password is regenerated each time.</p>
                </div>
                
                <div class="flex justify-between" id="session-modal-elapsed-row">
                    <span class="text-neutral-500">Elapsed Time</span>
                    <span class="font-semibold font-mono text-emerald-600" id="session-modal-elapsed">—</span>
                </div>
                <div class="flex justify-between" id="session-modal-remaining-row">
                    <span class="text-neutral-500">Remaining Time</span>
                    <span class="font-semibold font-mono text-blue-600" id="session-modal-remaining">—</span>
                </div>
            </div>
            <p class="mt-4 text-[11px] text-neutral-500">Timer starts when customer logs in on their PC using the credentials above.</p>
        </div>
    </div>

    <meta name="session-password-url" content="{{ url('/staff/pc-session/password') }}">

    @vite(['resources/js/staff-dashboard.js'])
</x-layouts.app>
