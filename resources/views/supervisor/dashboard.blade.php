<x-layouts.app :title="__('Supervisor Dashboard')">
    <div class="space-y-6">
        <!-- Header with Team Portal Link -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">{{ \App\Models\ProPlayer::TEAM_NAME }}</h1>
                <p class="text-sm text-neutral-500">Playing: {{ \App\Models\ProPlayer::GAME_NAME }}</p>
            </div>
            <a href="{{ route('team.portal') }}" target="_blank" 
                class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                Team Portal
            </a>
        </div>

        <!-- Tab Content -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900">
            @if($tab === 'sessions')
                @include('supervisor.partials.sessions-tab')
            @elseif($tab === 'players')
                @include('supervisor.partials.players-tab')
            @elseif($tab === 'schedules')
                @include('supervisor.partials.schedules-tab')
            @elseif($tab === 'attendance')
                @include('supervisor.partials.attendance-tab')
            @endif
        </div>
    </div>

    @push('head')
        <meta name="supervisor-active-url" content="{{ route('supervisor.sessions.active') }}">
    @endpush

    @if($tab === 'sessions')
        @vite('resources/js/supervisor-dashboard.js')
    @elseif($tab === 'players')
        @vite('resources/js/supervisor-players.js')
    @elseif($tab === 'schedules')
        @vite('resources/js/supervisor-schedules.js')
    @elseif($tab === 'attendance')
        @vite('resources/js/supervisor-attendance.js')
    @endif
</x-layouts.app>
