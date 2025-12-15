<x-layouts.app :title="__('Practice Schedules - Happy Net Team')">
    <div class="p-4 space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-blue-600">📅 Practice Schedules</h1>
                <p class="text-sm text-neutral-500">{{ $teamName }} - Glory Training Sessions</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('supervisor.players.index') }}" class="rounded bg-neutral-200 dark:bg-neutral-700 px-4 py-2 text-sm font-medium hover:bg-neutral-300">
                    👥 Players
                </a>
                <a href="{{ route('supervisor.attendance.report') }}" class="rounded bg-neutral-200 dark:bg-neutral-700 px-4 py-2 text-sm font-medium hover:bg-neutral-300">
                    📊 Report
                </a>
                <a href="{{ route('team.portal') }}" target="_blank" class="rounded bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
                    🔗 Team Portal
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded bg-green-100 border border-green-300 text-green-800 px-4 py-2 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Filter Tabs -->
        <div class="flex gap-2 border-b border-neutral-200 dark:border-neutral-700 pb-2">
            <a href="{{ route('supervisor.schedules.index', ['filter' => 'upcoming']) }}" 
               class="px-4 py-2 text-sm font-medium rounded-t {{ $filter === 'upcoming' ? 'bg-blue-600 text-white' : 'hover:bg-neutral-100 dark:hover:bg-neutral-700' }}">
                Upcoming
            </a>
            <a href="{{ route('supervisor.schedules.index', ['filter' => 'today']) }}" 
               class="px-4 py-2 text-sm font-medium rounded-t {{ $filter === 'today' ? 'bg-blue-600 text-white' : 'hover:bg-neutral-100 dark:hover:bg-neutral-700' }}">
                Today
            </a>
            <a href="{{ route('supervisor.schedules.index', ['filter' => 'week']) }}" 
               class="px-4 py-2 text-sm font-medium rounded-t {{ $filter === 'week' ? 'bg-blue-600 text-white' : 'hover:bg-neutral-100 dark:hover:bg-neutral-700' }}">
                This Week
            </a>
            <a href="{{ route('supervisor.schedules.index', ['filter' => 'all']) }}" 
               class="px-4 py-2 text-sm font-medium rounded-t {{ $filter === 'all' ? 'bg-blue-600 text-white' : 'hover:bg-neutral-100 dark:hover:bg-neutral-700' }}">
                All
            </a>
        </div>

        <!-- Create Schedule Form -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
            <h2 class="text-lg font-semibold mb-4">Create New Schedule</h2>
            <form method="POST" action="{{ route('supervisor.schedules.store') }}" class="grid gap-4 md:grid-cols-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium mb-1">Title *</label>
                    <select name="title" required class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-800 dark:border-neutral-600">
                        <option value="">Select Practice Type</option>
                        @foreach($practiceTypes as $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                        <option value="custom">Custom...</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Date *</label>
                    <input name="scheduled_date" type="date" required min="{{ date('Y-m-d') }}"
                           class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-800 dark:border-neutral-600">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium mb-1">Start *</label>
                        <input name="start_time" type="time" required value="09:00"
                               class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-800 dark:border-neutral-600">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">End *</label>
                        <input name="end_time" type="time" required value="17:00"
                               class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-800 dark:border-neutral-600">
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium mb-1">Description</label>
                    <textarea name="description" rows="2" 
                              class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-800 dark:border-neutral-600"
                              placeholder="Additional details about this practice session..."></textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Reserved PCs</label>
                    <div class="flex flex-wrap gap-1">
                        @for($i = 1; $i <= 10; $i++)
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="pc_numbers_reserved[]" value="{{ $i }}"
                                       class="rounded border-neutral-300">
                                <span class="ml-1 text-xs">{{ $i }}</span>
                            </label>
                        @endfor
                    </div>
                </div>
                <div class="md:col-span-3 flex justify-end">
                    <button type="submit" class="rounded bg-blue-600 px-6 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                        ➕ Create Schedule
                    </button>
                </div>
            </form>
        </div>

        <!-- Schedules List -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
            <h2 class="text-lg font-semibold mb-4">
                {{ ucfirst($filter) }} Schedules ({{ $schedules->count() }})
            </h2>
            
            @if($schedules->isEmpty())
                <div class="text-center py-8 text-neutral-500">
                    <p class="text-4xl mb-2">📅</p>
                    <p>No {{ $filter }} schedules found.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($schedules as $schedule)
                        <div class="rounded-lg border border-neutral-200 dark:border-neutral-600 p-4 
                            {{ $schedule->is_ongoing ? 'border-green-500 bg-green-50 dark:bg-green-900/20' : '' }}
                            {{ $schedule->status === 'cancelled' ? 'opacity-50' : '' }}">
                            <div class="flex items-start justify-between">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-semibold text-lg">{{ $schedule->title }}</h3>
                                        <span class="text-xs font-medium px-2 py-0.5 rounded
                                            {{ $schedule->status === 'upcoming' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $schedule->status === 'ongoing' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $schedule->status === 'completed' ? 'bg-neutral-100 text-neutral-800' : '' }}
                                            {{ $schedule->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                            {{ ucfirst($schedule->status) }}
                                        </span>
                                        @if($schedule->is_ongoing)
                                            <span class="text-xs font-medium px-2 py-0.5 rounded bg-green-500 text-white animate-pulse">
                                                🔴 LIVE NOW
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-neutral-600 dark:text-neutral-400 mt-1">
                                        📅 {{ $schedule->formatted_date }}
                                    </p>
                                    <p class="text-sm text-neutral-600 dark:text-neutral-400">
                                        ⏰ {{ $schedule->time_range }}
                                    </p>
                                    @if($schedule->description)
                                        <p class="text-sm text-neutral-500 mt-2">{{ $schedule->description }}</p>
                                    @endif
                                    @if($schedule->pc_numbers_reserved)
                                        <p class="text-xs text-neutral-500 mt-1">
                                            💻 Reserved PCs: {{ implode(', ', $schedule->pc_numbers_reserved) }}
                                        </p>
                                    @endif
                                </div>
                                <div class="flex flex-col gap-2">
                                    <a href="{{ route('supervisor.attendance.index', $schedule) }}" 
                                       class="rounded bg-blue-600 px-4 py-1.5 text-xs font-semibold text-white text-center hover:bg-blue-700">
                                        📋 Attendance
                                    </a>
                                    @if($schedule->status === 'upcoming')
                                        <button type="button"
                                                data-status-action="ongoing"
                                                data-schedule-id="{{ $schedule->id }}"
                                                class="rounded bg-green-600 px-4 py-1.5 text-xs font-semibold text-white hover:bg-green-700">
                                            ▶️ Start
                                        </button>
                                    @elseif($schedule->status === 'ongoing')
                                        <button type="button"
                                                data-status-action="completed"
                                                data-schedule-id="{{ $schedule->id }}"
                                                class="rounded bg-neutral-600 px-4 py-1.5 text-xs font-semibold text-white hover:bg-neutral-700">
                                            ✓ Complete
                                        </button>
                                    @endif
                                    @if($schedule->status !== 'cancelled' && $schedule->status !== 'completed')
                                        <button type="button"
                                                data-status-action="cancelled"
                                                data-schedule-id="{{ $schedule->id }}"
                                                class="rounded bg-red-100 px-4 py-1.5 text-xs font-medium text-red-700 hover:bg-red-200">
                                            ✗ Cancel
                                        </button>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Attendance Preview -->
                            <div class="mt-3 pt-3 border-t border-neutral-200 dark:border-neutral-600">
                                <p class="text-xs text-neutral-500 mb-2">Attendance Status:</p>
                                <div class="flex flex-wrap gap-1">
                                    @foreach($schedule->attendances as $attendance)
                                        <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full
                                            {{ $attendance->status === 'present' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $attendance->status === 'absent' ? 'bg-red-100 text-red-800' : '' }}
                                            {{ $attendance->status === 'late' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $attendance->status === 'excused' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $attendance->status === 'pending' ? 'bg-neutral-100 text-neutral-600' : '' }}">
                                            {{ $attendance->player->gamer_tag }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    @vite(['resources/js/supervisor-schedules.js'])
</x-layouts.app>
