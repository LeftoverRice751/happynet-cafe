<div class="p-6 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">Practice Schedules</h2>
            <p class="text-xs text-neutral-500">Manage team practice sessions</p>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="flex gap-2 border-b border-neutral-200 dark:border-neutral-700 pb-3">
        <a href="{{ route('supervisor.dashboard', ['tab' => 'schedules', 'filter' => 'upcoming']) }}" 
            class="px-4 py-1.5 rounded-t text-sm font-medium transition {{ $filter === 'upcoming' ? 'bg-blue-600 text-white' : 'text-neutral-600 hover:bg-neutral-100 dark:text-neutral-400 dark:hover:bg-neutral-800' }}">
            Upcoming
        </a>
        <a href="{{ route('supervisor.dashboard', ['tab' => 'schedules', 'filter' => 'today']) }}" 
            class="px-4 py-1.5 rounded-t text-sm font-medium transition {{ $filter === 'today' ? 'bg-blue-600 text-white' : 'text-neutral-600 hover:bg-neutral-100 dark:text-neutral-400 dark:hover:bg-neutral-800' }}">
            Today
        </a>
        <a href="{{ route('supervisor.dashboard', ['tab' => 'schedules', 'filter' => 'week']) }}" 
            class="px-4 py-1.5 rounded-t text-sm font-medium transition {{ $filter === 'week' ? 'bg-blue-600 text-white' : 'text-neutral-600 hover:bg-neutral-100 dark:text-neutral-400 dark:hover:bg-neutral-800' }}">
            This Week
        </a>
        <a href="{{ route('supervisor.dashboard', ['tab' => 'schedules', 'filter' => 'all']) }}" 
            class="px-4 py-1.5 rounded-t text-sm font-medium transition {{ $filter === 'all' ? 'bg-blue-600 text-white' : 'text-neutral-600 hover:bg-neutral-100 dark:text-neutral-400 dark:hover:bg-neutral-800' }}">
            All
        </a>
    </div>

    <!-- Add Schedule Form -->
    <div class="rounded-lg border border-purple-200 bg-purple-50 p-4 dark:border-purple-800 dark:bg-purple-900/20">
        <h3 class="text-sm font-semibold text-purple-800 dark:text-purple-300 mb-3">Create New Schedule</h3>
        <form method="POST" action="{{ route('supervisor.schedules.store') }}" class="grid gap-4 md:grid-cols-3">
            @csrf
            <div>
                <label class="block text-xs font-medium text-purple-700 dark:text-purple-300">Title *</label>
                <input name="title" required placeholder="e.g. Ranked Practice"
                    class="w-full rounded border border-purple-300 bg-white px-2 py-1.5 text-sm dark:border-purple-700 dark:bg-neutral-800" />
            </div>
            <div>
                <label class="block text-xs font-medium text-purple-700 dark:text-purple-300">Date *</label>
                <input name="scheduled_date" type="date" required min="{{ date('Y-m-d') }}"
                    class="w-full rounded border border-purple-300 bg-white px-2 py-1.5 text-sm dark:border-purple-700 dark:bg-neutral-800" />
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-medium text-purple-700 dark:text-purple-300">Start *</label>
                    <input name="start_time" type="time" required
                        class="w-full rounded border border-purple-300 bg-white px-2 py-1.5 text-sm dark:border-purple-700 dark:bg-neutral-800" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-purple-700 dark:text-purple-300">End *</label>
                    <input name="end_time" type="time" required
                        class="w-full rounded border border-purple-300 bg-white px-2 py-1.5 text-sm dark:border-purple-700 dark:bg-neutral-800" />
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-purple-700 dark:text-purple-300">Description</label>
                <input name="description" placeholder="Optional notes about this practice"
                    class="w-full rounded border border-purple-300 bg-white px-2 py-1.5 text-sm dark:border-purple-700 dark:bg-neutral-800" />
            </div>
            <div class="flex items-end">
                <button type="submit" class="rounded bg-purple-600 px-6 py-1.5 text-sm font-semibold text-white hover:bg-purple-700 transition">
                    Create Schedule
                </button>
            </div>
        </form>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700 dark:border-green-800 dark:bg-green-900/30 dark:text-green-400">
            {{ session('success') }}
        </div>
    @endif

    <!-- Schedules List -->
    <div class="space-y-3">
        @forelse($schedules as $schedule)
            @php
                $isPast = \Carbon\Carbon::parse($schedule->scheduled_date)->isPast() && $schedule->status !== 'ongoing';
                $isToday = \Carbon\Carbon::parse($schedule->scheduled_date)->isToday();
            @endphp
            <div class="rounded-lg border {{ $schedule->status === 'ongoing' ? 'border-emerald-300 bg-emerald-50 dark:border-emerald-700 dark:bg-emerald-900/20' : ($isPast ? 'border-neutral-200 bg-neutral-50 dark:border-neutral-700 dark:bg-neutral-800/50' : 'border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-800') }} p-4">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <h4 class="font-semibold {{ $isPast ? 'text-neutral-500' : 'text-neutral-900 dark:text-white' }}">
                                {{ $schedule->title }}
                            </h4>
                            @if($schedule->status === 'ongoing')
                                <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-400 animate-pulse">
                                    🟢 LIVE
                                </span>
                            @elseif($schedule->status === 'completed')
                                <span class="inline-flex items-center rounded-full bg-blue-100 px-2 py-0.5 text-[10px] font-semibold text-blue-700 dark:bg-blue-900/50 dark:text-blue-400">
                                    ✓ Completed
                                </span>
                            @elseif($schedule->status === 'cancelled')
                                <span class="inline-flex items-center rounded-full bg-red-100 px-2 py-0.5 text-[10px] font-semibold text-red-700 dark:bg-red-900/50 dark:text-red-400">
                                    ✕ Cancelled
                                </span>
                            @elseif($isToday)
                                <span class="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-700 dark:bg-amber-900/50 dark:text-amber-400">
                                    📅 Today
                                </span>
                            @endif
                        </div>
                        <div class="mt-1 flex items-center gap-4 text-sm text-neutral-500">
                            <span>📅 {{ \Carbon\Carbon::parse($schedule->scheduled_date)->format('M d, Y') }}</span>
                            <span>🕐 {{ \Carbon\Carbon::parse($schedule->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('g:i A') }}</span>
                        </div>
                        @if($schedule->description)
                            <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">{{ $schedule->description }}</p>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-2">
                        @if($schedule->status === 'scheduled')
                            <form method="POST" action="{{ route('supervisor.schedules.status', $schedule) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="ongoing">
                                <button type="submit" class="rounded bg-emerald-600 px-3 py-1 text-xs font-semibold text-white hover:bg-emerald-700">
                                    Start
                                </button>
                            </form>
                        @endif
                        
                        @if($schedule->status === 'ongoing')
                            <form method="POST" action="{{ route('supervisor.schedules.status', $schedule) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="rounded bg-blue-600 px-3 py-1 text-xs font-semibold text-white hover:bg-blue-700">
                                    Complete
                                </button>
                            </form>
                        @endif
                        
                        <a href="{{ route('supervisor.attendance.index', $schedule) }}" 
                            class="rounded bg-neutral-200 px-3 py-1 text-xs font-semibold text-neutral-700 hover:bg-neutral-300 dark:bg-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-600">
                            Attendance
                        </a>

                        @if($schedule->status === 'scheduled')
                            <form method="POST" action="{{ route('supervisor.schedules.status', $schedule) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="text-xs text-red-600 hover:text-red-800 dark:text-red-400">
                                    Cancel
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <svg class="mx-auto h-16 w-16 text-neutral-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="mt-4 text-neutral-500">No schedules found. Create one above.</p>
            </div>
        @endforelse
    </div>
</div>
