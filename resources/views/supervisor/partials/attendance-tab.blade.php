<div class="p-6 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">Attendance Report</h2>
            <p class="text-xs text-neutral-500">Track player attendance across practice sessions</p>
        </div>
    </div>

    <!-- Date Filter -->
    <form method="GET" action="{{ route('supervisor.dashboard') }}" class="rounded-lg border border-neutral-200 bg-neutral-50 p-4 dark:border-neutral-700 dark:bg-neutral-800">
        <input type="hidden" name="tab" value="attendance">
        <div class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-medium text-neutral-600 dark:text-neutral-400">From Date</label>
                <input type="date" name="start_date" value="{{ $attendanceData['start_date'] ?? '' }}"
                    class="rounded border border-neutral-300 px-3 py-1.5 text-sm dark:border-neutral-600 dark:bg-neutral-700" />
            </div>
            <div>
                <label class="block text-xs font-medium text-neutral-600 dark:text-neutral-400">To Date</label>
                <input type="date" name="end_date" value="{{ $attendanceData['end_date'] ?? '' }}"
                    class="rounded border border-neutral-300 px-3 py-1.5 text-sm dark:border-neutral-600 dark:bg-neutral-700" />
            </div>
            <button type="submit" class="rounded bg-blue-600 px-4 py-1.5 text-sm font-semibold text-white hover:bg-blue-700">
                Filter
            </button>
            <a href="{{ route('supervisor.dashboard', ['tab' => 'attendance']) }}" class="text-sm text-neutral-500 hover:text-neutral-700">
                Reset
            </a>
        </div>
    </form>

    <!-- Summary Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="rounded-lg border border-neutral-200 bg-white p-4 dark:border-neutral-700 dark:bg-neutral-800">
            <p class="text-xs text-neutral-500">Total Schedules</p>
            <p class="text-2xl font-bold text-neutral-900 dark:text-white">{{ $attendanceData['total_schedules'] ?? 0 }}</p>
        </div>
        <div class="rounded-lg border border-neutral-200 bg-white p-4 dark:border-neutral-700 dark:bg-neutral-800">
            <p class="text-xs text-neutral-500">Active Players</p>
            <p class="text-2xl font-bold text-neutral-900 dark:text-white">{{ $players->where('status', 'active')->count() }}</p>
        </div>
        <div class="rounded-lg border border-neutral-200 bg-white p-4 dark:border-neutral-700 dark:bg-neutral-800">
            <p class="text-xs text-neutral-500">Period</p>
            <p class="text-sm font-semibold text-neutral-700 dark:text-neutral-300">
                {{ \Carbon\Carbon::parse($attendanceData['start_date'] ?? now())->format('M d') }} - 
                {{ \Carbon\Carbon::parse($attendanceData['end_date'] ?? now())->format('M d, Y') }}
            </p>
        </div>
        <div class="rounded-lg border border-neutral-200 bg-white p-4 dark:border-neutral-700 dark:bg-neutral-800">
            <p class="text-xs text-neutral-500">Avg Attendance</p>
            @php
                $avgRate = $players->count() > 0 ? $players->avg('attendance_rate') : 0;
            @endphp
            <p class="text-2xl font-bold {{ $avgRate >= 80 ? 'text-emerald-600' : ($avgRate >= 60 ? 'text-amber-600' : 'text-red-600') }}">
                {{ number_format($avgRate, 1) }}%
            </p>
        </div>
    </div>

    <!-- Player Attendance Grid -->
    <div class="rounded-lg border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-neutral-200 dark:divide-neutral-700">
                <thead class="bg-neutral-50 dark:bg-neutral-900">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-neutral-600 dark:text-neutral-400">Player</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-neutral-600 dark:text-neutral-400">Role</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-neutral-600 dark:text-neutral-400">Present</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-neutral-600 dark:text-neutral-400">Late</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-neutral-600 dark:text-neutral-400">Absent</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-neutral-600 dark:text-neutral-400">Excused</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-neutral-600 dark:text-neutral-400">Rate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse($players as $player)
                        @php
                            $present = $player->attendances->where('status', 'present')->count();
                            $late = $player->attendances->where('status', 'late')->count();
                            $absent = $player->attendances->where('status', 'absent')->count();
                            $excused = $player->attendances->where('status', 'excused')->count();
                            $total = $present + $late + $absent + $excused;
                            $rate = $total > 0 ? round((($present + $late) / $total) * 100, 1) : 0;
                        @endphp
                        <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800/50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if($player->profile_photo)
                                        <img src="{{ Storage::url($player->profile_photo) }}" class="w-8 h-8 rounded-full object-cover">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white font-bold text-xs">
                                            {{ strtoupper(substr($player->gamer_name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-neutral-900 dark:text-white">{{ $player->gamer_name }}</p>
                                        <p class="text-xs text-amber-600">{{ $player->gamer_tag }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded bg-blue-100 px-2 py-0.5 text-[10px] font-semibold text-blue-700 dark:bg-blue-900/50 dark:text-blue-400">
                                    {{ $player->role }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 font-semibold text-sm dark:bg-emerald-900/50 dark:text-emerald-400">
                                    {{ $present }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-amber-100 text-amber-700 font-semibold text-sm dark:bg-amber-900/50 dark:text-amber-400">
                                    {{ $late }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-red-100 text-red-700 font-semibold text-sm dark:bg-red-900/50 dark:text-red-400">
                                    {{ $absent }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-semibold text-sm dark:bg-blue-900/50 dark:text-blue-400">
                                    {{ $excused }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <div class="w-16 h-2 rounded-full bg-neutral-200 dark:bg-neutral-700 overflow-hidden">
                                        <div class="h-full rounded-full {{ $rate >= 80 ? 'bg-emerald-500' : ($rate >= 60 ? 'bg-amber-500' : 'bg-red-500') }} attendance-bar"
                                            data-width="{{ $rate }}"></div>
                                    </div>
                                    <span class="text-sm font-semibold {{ $rate >= 80 ? 'text-emerald-600' : ($rate >= 60 ? 'text-amber-600' : 'text-red-600') }}">
                                        {{ $rate }}%
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-neutral-500">
                                No players found. Add players in the Team Players tab first.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Legend -->
    <div class="flex items-center justify-center gap-6 text-xs text-neutral-500">
        <span class="flex items-center gap-1">
            <span class="w-3 h-3 rounded-full bg-emerald-500"></span> Present
        </span>
        <span class="flex items-center gap-1">
            <span class="w-3 h-3 rounded-full bg-amber-500"></span> Late
        </span>
        <span class="flex items-center gap-1">
            <span class="w-3 h-3 rounded-full bg-red-500"></span> Absent
        </span>
        <span class="flex items-center gap-1">
            <span class="w-3 h-3 rounded-full bg-blue-500"></span> Excused
        </span>
    </div>
</div>
