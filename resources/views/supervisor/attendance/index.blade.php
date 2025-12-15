<x-layouts.app :title="__('Attendance - ' . $schedule->title)">
    <div class="p-4 space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('supervisor.schedules.index') }}" class="text-sm text-blue-600 hover:underline">
                    ← Back to Schedules
                </a>
                <h1 class="text-2xl font-bold mt-1">📋 {{ $schedule->title }}</h1>
                <p class="text-sm text-neutral-500">
                    {{ $schedule->formatted_date }} • {{ $schedule->time_range }}
                </p>
            </div>
            <div class="flex gap-2">
                <span class="text-xs font-medium px-3 py-1.5 rounded
                    {{ $schedule->status === 'upcoming' ? 'bg-blue-100 text-blue-800' : '' }}
                    {{ $schedule->status === 'ongoing' ? 'bg-green-100 text-green-800' : '' }}
                    {{ $schedule->status === 'completed' ? 'bg-neutral-100 text-neutral-800' : '' }}
                    {{ $schedule->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                    {{ ucfirst($schedule->status) }}
                </span>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded bg-green-100 border border-green-300 text-green-800 px-4 py-2 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Quick Actions -->
        @if($schedule->status !== 'completed' && $schedule->status !== 'cancelled')
            <div class="flex gap-2">
                <button type="button"
                        data-mark-all-present
                        data-schedule-id="{{ $schedule->id }}"
                        class="rounded bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">
                    ✓ Mark All Present
                </button>
            </div>
        @endif

        <!-- Attendance Form -->
        <form method="POST" action="{{ route('supervisor.attendance.bulk', $schedule) }}" id="attendance-form">
            @csrf
            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-neutral-50 dark:bg-neutral-800">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium">Player</th>
                            <th class="px-4 py-3 text-left font-medium">IGN</th>
                            <th class="px-4 py-3 text-left font-medium">Role</th>
                            <th class="px-4 py-3 text-left font-medium">Status</th>
                            <th class="px-4 py-3 text-left font-medium">Check-in</th>
                            <th class="px-4 py-3 text-left font-medium">Check-out</th>
                            <th class="px-4 py-3 text-left font-medium">Notes</th>
                            <th class="px-4 py-3 text-left font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                        @foreach($schedule->attendances as $attendance)
                            <tr data-attendance-id="{{ $attendance->id }}" class="hover:bg-neutral-50 dark:hover:bg-neutral-800">
                                <input type="hidden" name="attendances[{{ $loop->index }}][id]" value="{{ $attendance->id }}">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-neutral-200 dark:bg-neutral-700 flex items-center justify-center overflow-hidden">
                                            @if($attendance->player->profile_photo)
                                                <img src="{{ Storage::url($attendance->player->profile_photo) }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-sm">🎮</span>
                                            @endif
                                        </div>
                                        <span class="font-medium">{{ $attendance->player->gamer_name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-blue-600 font-medium">{{ $attendance->player->gamer_tag }}</td>
                                <td class="px-4 py-3 text-neutral-500">{{ $attendance->player->role ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <select name="attendances[{{ $loop->index }}][status]" 
                                            class="rounded border px-2 py-1 text-sm status-select
                                            {{ $attendance->status === 'present' ? 'bg-green-50 border-green-300' : '' }}
                                            {{ $attendance->status === 'absent' ? 'bg-red-50 border-red-300' : '' }}
                                            {{ $attendance->status === 'late' ? 'bg-yellow-50 border-yellow-300' : '' }}
                                            {{ $attendance->status === 'excused' ? 'bg-blue-50 border-blue-300' : '' }}
                                            dark:bg-neutral-700 dark:border-neutral-600">
                                        @foreach($statuses as $key => $label)
                                            <option value="{{ $key }}" {{ $attendance->status === $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-3 text-xs text-neutral-500" data-checkin>
                                    {{ $attendance->check_in_time ? $attendance->check_in_time->format('g:i A') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-xs text-neutral-500" data-checkout>
                                    {{ $attendance->check_out_time ? $attendance->check_out_time->format('g:i A') : '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text" name="attendances[{{ $loop->index }}][notes]" 
                                           value="{{ $attendance->notes }}"
                                           placeholder="Optional notes..."
                                           class="w-full rounded border px-2 py-1 text-xs dark:bg-neutral-700 dark:border-neutral-600">
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-1">
                                        @if(!$attendance->check_in_time)
                                            <button type="button"
                                                    data-check-in="{{ $attendance->id }}"
                                                    class="rounded bg-green-100 px-2 py-1 text-xs text-green-700 hover:bg-green-200">
                                                Check In
                                            </button>
                                        @elseif(!$attendance->check_out_time)
                                            <button type="button"
                                                    data-check-out="{{ $attendance->id }}"
                                                    class="rounded bg-neutral-100 px-2 py-1 text-xs text-neutral-700 hover:bg-neutral-200">
                                                Check Out
                                            </button>
                                        @else
                                            <span class="text-xs text-neutral-400">Done</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="submit" class="rounded bg-blue-600 px-6 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    💾 Save Attendance
                </button>
            </div>
        </form>

        <!-- Summary -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
            <h3 class="font-semibold mb-3">Attendance Summary</h3>
            <div class="grid grid-cols-5 gap-4 text-center">
                @php
                    $summary = [
                        'present' => $schedule->attendances->where('status', 'present')->count(),
                        'absent' => $schedule->attendances->where('status', 'absent')->count(),
                        'late' => $schedule->attendances->where('status', 'late')->count(),
                        'excused' => $schedule->attendances->where('status', 'excused')->count(),
                        'pending' => $schedule->attendances->where('status', 'pending')->count(),
                    ];
                @endphp
                <div class="p-3 rounded bg-green-50 dark:bg-green-900/20">
                    <p class="text-2xl font-bold text-green-600">{{ $summary['present'] }}</p>
                    <p class="text-xs text-green-700">Present</p>
                </div>
                <div class="p-3 rounded bg-red-50 dark:bg-red-900/20">
                    <p class="text-2xl font-bold text-red-600">{{ $summary['absent'] }}</p>
                    <p class="text-xs text-red-700">Absent</p>
                </div>
                <div class="p-3 rounded bg-yellow-50 dark:bg-yellow-900/20">
                    <p class="text-2xl font-bold text-yellow-600">{{ $summary['late'] }}</p>
                    <p class="text-xs text-yellow-700">Late</p>
                </div>
                <div class="p-3 rounded bg-blue-50 dark:bg-blue-900/20">
                    <p class="text-2xl font-bold text-blue-600">{{ $summary['excused'] }}</p>
                    <p class="text-xs text-blue-700">Excused</p>
                </div>
                <div class="p-3 rounded bg-neutral-50 dark:bg-neutral-800">
                    <p class="text-2xl font-bold text-neutral-600">{{ $summary['pending'] }}</p>
                    <p class="text-xs text-neutral-500">Pending</p>
                </div>
            </div>
        </div>
    </div>

    @vite(['resources/js/supervisor-attendance.js'])
</x-layouts.app>
