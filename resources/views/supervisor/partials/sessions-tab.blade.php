<div class="p-6 space-y-6" data-page="supervisor-dashboard">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">PC Sessions</h2>
            <p class="text-xs text-neutral-500">Live status for 10 bootcamp PCs</p>
        </div>
        <span class="text-[11px] text-neutral-500" id="last-updated-supervisor">Updated now</span>
    </div>

    <!-- Quick Start Session for Registered Player -->
    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20">
        <h3 class="text-sm font-semibold text-blue-800 dark:text-blue-300 mb-3">Quick Start Session (Registered Player)</h3>
        <form id="supervisor-start-form" method="POST" action="{{ route('supervisor.gamer-sessions.start') }}" class="grid gap-3 md:grid-cols-4 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-medium text-blue-700 dark:text-blue-300">Player</label>
                <select name="player_id" class="w-full rounded border border-blue-300 bg-white px-2 py-1.5 text-sm dark:border-blue-700 dark:bg-neutral-800" required>
                    <option value="" disabled selected>Select player</option>
                    @foreach(\App\Models\ProPlayer::active()->orderBy('gamer_name')->get() as $player)
                        <option value="{{ $player->id }}" data-name="{{ $player->gamer_name }}" data-tag="{{ $player->gamer_tag }}">
                            {{ $player->gamer_name }} ({{ $player->gamer_tag }}) - {{ $player->role }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-blue-700 dark:text-blue-300">PC Number (1-10)</label>
                <select name="pc_number" class="w-full rounded border border-blue-300 bg-white px-2 py-1.5 text-sm dark:border-blue-700 dark:bg-neutral-800" required>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}">PC {{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="md:col-span-2 flex items-end">
                <button type="submit" id="supervisor-start-submit" class="rounded bg-blue-600 px-6 py-1.5 text-sm font-semibold text-white hover:bg-blue-700 transition">
                    Start Session
                </button>
            </div>
        </form>
    </div>

    <!-- Pending Sessions (Waiting for Player Login) -->
    @if(isset($pendingSessions) && $pendingSessions->count() > 0)
    <div class="overflow-x-auto text-sm">
        <div class="flex items-center gap-2 mb-3">
            <span class="inline-flex items-center justify-center w-3 h-3 rounded-full bg-amber-500 animate-pulse"></span>
            <h3 class="text-sm font-semibold text-amber-700 dark:text-amber-400">Pending Sessions (Waiting for Player Login)</h3>
            <span class="text-xs text-neutral-500">({{ $pendingSessions->count() }} pending)</span>
        </div>
        <table class="min-w-full divide-y divide-amber-200 dark:divide-amber-800 border border-amber-200 dark:border-amber-800 rounded-lg overflow-hidden mb-6">
            <thead class="bg-amber-50 dark:bg-amber-900/30 text-xs uppercase text-amber-700 dark:text-amber-300">
                <tr>
                    <th class="px-4 py-3 text-left">PC</th>
                    <th class="px-4 py-3 text-left">Player</th>
                    <th class="px-4 py-3 text-left">Tag</th>
                    <th class="px-4 py-3 text-left">Created</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber-100 dark:divide-amber-800 bg-amber-50/50 dark:bg-amber-900/10">
                @foreach($pendingSessions as $session)
                    <tr data-session-id="{{ $session->id }}">
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-amber-200 text-amber-800 font-bold dark:bg-amber-800/50 dark:text-amber-300 animate-pulse">
                                {{ $session->pc_number }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-medium text-amber-800 dark:text-amber-300">{{ $session->gamer_name }}</td>
                        <td class="px-4 py-3 text-amber-600 dark:text-amber-400">{{ $session->gamer_tag ?? 'n/a' }}</td>
                        <td class="px-4 py-3 text-xs text-amber-600 dark:text-amber-400">{{ \Carbon\Carbon::parse($session->created_at)->format('M d, g:i A') }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800 dark:bg-amber-800/50 dark:text-amber-300">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                Waiting for Login
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('supervisor.gamer-sessions.cancel', $session) }}" onsubmit="return confirm('Cancel this pending session?');">
                                @csrf
                                @method('DELETE')
                                <button class="rounded bg-neutral-500 px-4 py-1.5 text-xs font-semibold text-white hover:bg-neutral-600 transition">
                                    Cancel
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Active Sessions Table -->
    <div class="overflow-x-auto text-sm">
        <div class="flex items-center gap-2 mb-3">
            <span class="inline-flex items-center justify-center w-3 h-3 rounded-full bg-emerald-500"></span>
            <h3 class="text-sm font-semibold text-emerald-700 dark:text-emerald-400">Active Sessions</h3>
            <span class="text-xs text-neutral-500">({{ $activeSessions->count() }} active)</span>
        </div>
        <table class="min-w-full divide-y divide-neutral-200 dark:divide-neutral-700">
            <thead class="bg-neutral-50 dark:bg-neutral-800 text-xs uppercase text-neutral-600 dark:text-neutral-300">
                <tr>
                    <th class="px-4 py-3 text-left">PC</th>
                    <th class="px-4 py-3 text-left">Player</th>
                    <th class="px-4 py-3 text-left">Tag</th>
                    <th class="px-4 py-3 text-left">Started</th>
                    <th class="px-4 py-3 text-left">Elapsed</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700" id="supervisor-active-body">
                @forelse($activeSessions as $session)
                    <tr data-session-id="{{ $session->id }}" data-start-time="{{ \Carbon\Carbon::parse($session->start_time)->toIso8601String() }}">
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-emerald-100 text-emerald-800 font-bold dark:bg-emerald-900/50 dark:text-emerald-400">
                                {{ $session->pc_number }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $session->gamer_name }}</td>
                        <td class="px-4 py-3 text-neutral-500">{{ $session->gamer_tag ?? 'n/a' }}</td>
                        <td class="px-4 py-3 text-xs text-neutral-500">{{ \Carbon\Carbon::parse($session->start_time)->format('M d, g:i A') }}</td>
                        <td class="px-4 py-3 text-sm font-mono text-emerald-600" data-elapsed>--:--:--</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-400">
                                🟢 Active
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('supervisor.gamer-sessions.end', $session) }}">
                                @csrf
                                <button class="rounded bg-red-600 px-4 py-1.5 text-xs font-semibold text-white hover:bg-red-700 transition">
                                    End Session
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-neutral-500">
                            <div class="flex flex-col items-center gap-2">
                                <svg class="h-12 w-12 text-neutral-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <p>No active sessions</p>
                                <p class="text-xs">Players can log in from Floor 2 or you can start a session above.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PC Grid Overview -->
    <div>
        <h3 class="text-sm font-semibold text-neutral-700 dark:text-neutral-300 mb-3">PC Overview</h3>
        <div class="grid grid-cols-5 md:grid-cols-10 gap-2">
            @for($i = 1; $i <= 10; $i++)
                @php
                    $pcSession = $activeSessions->firstWhere('pc_number', $i);
                    $pendingSession = isset($pendingSessions) ? $pendingSessions->firstWhere('pc_number', $i) : null;
                @endphp
                <div class="relative rounded-lg border-2 p-3 text-center transition
                    @if($pcSession)
                        border-emerald-500 bg-emerald-50 dark:bg-emerald-900/20
                    @elseif($pendingSession)
                        border-amber-500 bg-amber-50 dark:bg-amber-900/20 animate-pulse
                    @else
                        border-neutral-200 bg-neutral-50 dark:border-neutral-700 dark:bg-neutral-800
                    @endif">
                    <span class="block text-lg font-bold 
                        @if($pcSession)
                            text-emerald-700 dark:text-emerald-400
                        @elseif($pendingSession)
                            text-amber-700 dark:text-amber-400
                        @else
                            text-neutral-400
                        @endif">{{ $i }}</span>
                    <span class="block text-[10px] 
                        @if($pcSession)
                            text-emerald-600
                        @elseif($pendingSession)
                            text-amber-600
                        @else
                            text-neutral-400
                        @endif">
                        @if($pcSession)
                            In Use
                        @elseif($pendingSession)
                            Reserved
                        @else
                            Available
                        @endif
                    </span>
                    @if($pcSession)
                        <span class="block text-[9px] text-emerald-600 truncate" title="{{ $pcSession->gamer_tag }}">
                            {{ $pcSession->gamer_tag }}
                        </span>
                    @elseif($pendingSession)
                        <span class="block text-[9px] text-amber-600 truncate" title="{{ $pendingSession->gamer_tag }}">
                            {{ $pendingSession->gamer_tag }}
                        </span>
                    @endif
                </div>
            @endfor
        </div>
        <div class="flex items-center gap-4 mt-3 text-xs text-neutral-500">
            <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-emerald-500"></span> Active</span>
            <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-amber-500"></span> Pending</span>
            <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-neutral-300 dark:bg-neutral-600"></span> Available</span>
        </div>
    </div>

    <!-- Network Monitoring Section -->
    <div class="mt-6">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.14 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>
                </svg>
                <h3 class="text-sm font-semibold text-neutral-700 dark:text-neutral-300">Network Status</h3>
                <span class="inline-flex items-center gap-1 text-[10px] text-emerald-600 dark:text-emerald-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Live
                </span>
                <span class="text-[11px] text-neutral-400" id="network-last-updated">Auto-updating</span>
            </div>
            <button id="refresh-ping-btn" class="inline-flex items-center gap-1 rounded bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Server Ping
            </button>
        </div>
        
        <div class="rounded-lg border border-blue-200 dark:border-blue-800 overflow-hidden">
            <table class="min-w-full divide-y divide-blue-200 dark:divide-blue-800">
                <thead class="bg-blue-50 dark:bg-blue-900/30 text-xs uppercase text-blue-700 dark:text-blue-300">
                    <tr>
                        <th class="px-4 py-3 text-left">PC</th>
                        <th class="px-4 py-3 text-left">Player</th>
                        <th class="px-4 py-3 text-left">IP Address</th>
                        <th class="px-4 py-3 text-center">Ping (ms)</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-left">Last Check</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-100 dark:divide-blue-800 bg-white dark:bg-neutral-900" id="network-status-body">
                    @forelse($activeSessions as $session)
                        <tr data-session-id="{{ $session->id }}">
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-100 text-blue-800 font-bold text-sm dark:bg-blue-900/50 dark:text-blue-400">
                                    {{ $session->pc_number }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div>
                                    <p class="font-medium text-neutral-900 dark:text-white">{{ $session->gamer_name }}</p>
                                    <p class="text-xs text-blue-600">{{ $session->gamer_tag }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-mono text-sm text-neutral-600 dark:text-neutral-400" data-ip>
                                {{ $session->ip_address ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-center" data-ping>
                                @if($session->ping_latency !== null)
                                    <span class="inline-flex items-center justify-center min-w-[3rem] rounded-full px-2.5 py-0.5 text-sm font-bold
                                        @if($session->ping_latency < 30)
                                            bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-400
                                        @elseif($session->ping_latency < 60)
                                            bg-green-100 text-green-700 dark:bg-green-900/50 dark:text-green-400
                                        @elseif($session->ping_latency < 100)
                                            bg-amber-100 text-amber-700 dark:bg-amber-900/50 dark:text-amber-400
                                        @else
                                            bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-400
                                        @endif">
                                        {{ $session->ping_latency }}
                                    </span>
                                @else
                                    <span class="text-neutral-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center" data-status>
                                @php
                                    $pingStatus = $session->ping_status ?? 'unknown';
                                    $statusConfig = match($pingStatus) {
                                        'excellent' => ['bg' => 'bg-emerald-500', 'text' => 'Excellent', 'icon' => '🟢'],
                                        'good' => ['bg' => 'bg-green-500', 'text' => 'Good', 'icon' => '🟢'],
                                        'fair' => ['bg' => 'bg-amber-500', 'text' => 'Fair', 'icon' => '🟡'],
                                        'poor' => ['bg' => 'bg-red-500', 'text' => 'Poor', 'icon' => '🔴'],
                                        default => ['bg' => 'bg-neutral-400', 'text' => 'Unknown', 'icon' => '⚪'],
                                    };
                                @endphp
                                <span class="inline-flex items-center gap-1 text-xs font-medium">
                                    <span class="w-2 h-2 rounded-full {{ $statusConfig['bg'] }}"></span>
                                    {{ $statusConfig['text'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-neutral-500" data-last-ping>
                                {{ $session->last_ping_at ? $session->last_ping_at->diffForHumans() : 'Never' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-neutral-500">
                                <p>No active sessions to monitor.</p>
                                <p class="text-xs mt-1">Start a session above to see network status.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Ping Legend -->
        <div class="flex items-center justify-center gap-6 mt-3 text-xs text-neutral-500">
            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> &lt;30ms Excellent</span>
            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-green-500"></span> 30-59ms Good</span>
            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-amber-500"></span> 60-99ms Fair</span>
            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-red-500"></span> ≥100ms Poor</span>
        </div>
    </div>
</div>
