<x-layouts.app :title="__('Attendance Report - Happy Net Team')">
    <div class="p-4 space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-blue-600">📊 Attendance Report</h1>
                <p class="text-sm text-neutral-500">{{ $teamName }} - Glory Team</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('supervisor.players.index') }}" class="rounded bg-neutral-200 dark:bg-neutral-700 px-4 py-2 text-sm font-medium hover:bg-neutral-300">
                    👥 Players
                </a>
                <a href="{{ route('supervisor.schedules.index') }}" class="rounded bg-neutral-200 dark:bg-neutral-700 px-4 py-2 text-sm font-medium hover:bg-neutral-300">
                    📅 Schedules
                </a>
            </div>
        </div>

        <!-- Date Filter -->
        <form method="GET" action="{{ route('supervisor.attendance.report') }}" class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
            <div class="flex items-end gap-4">
                <div>
                    <label class="block text-xs font-medium mb-1">Start Date</label>
                    <input type="date" name="start_date" value="{{ $startDate }}"
                           class="rounded border px-3 py-2 text-sm dark:bg-neutral-800 dark:border-neutral-600">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">End Date</label>
                    <input type="date" name="end_date" value="{{ $endDate }}"
                           class="rounded border px-3 py-2 text-sm dark:bg-neutral-800 dark:border-neutral-600">
                </div>
                <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    🔍 Filter
                </button>
            </div>
        </form>

        <!-- Report Table -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-neutral-50 dark:bg-neutral-800">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Player</th>
                        <th class="px-4 py-3 text-left font-medium">IGN</th>
                        <th class="px-4 py-3 text-center font-medium">Total</th>
                        <th class="px-4 py-3 text-center font-medium text-green-600">Present</th>
                        <th class="px-4 py-3 text-center font-medium text-yellow-600">Late</th>
                        <th class="px-4 py-3 text-center font-medium text-red-600">Absent</th>
                        <th class="px-4 py-3 text-center font-medium text-blue-600">Excused</th>
                        <th class="px-4 py-3 text-center font-medium">Rate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @foreach($report as $data)
                        <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-neutral-200 dark:bg-neutral-700 flex items-center justify-center overflow-hidden">
                                        @if($data['player']->profile_photo)
                                            <img src="{{ Storage::url($data['player']->profile_photo) }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-sm">🎮</span>
                                        @endif
                                    </div>
                                    <span class="font-medium">{{ $data['player']->gamer_name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-blue-600 font-medium">{{ $data['player']->gamer_tag }}</td>
                            <td class="px-4 py-3 text-center">{{ $data['total'] }}</td>
                            <td class="px-4 py-3 text-center text-green-600 font-semibold">{{ $data['present'] }}</td>
                            <td class="px-4 py-3 text-center text-yellow-600">{{ $data['late'] }}</td>
                            <td class="px-4 py-3 text-center text-red-600">{{ $data['absent'] }}</td>
                            <td class="px-4 py-3 text-center text-blue-600">{{ $data['excused'] }}</td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <div class="w-16 bg-neutral-200 dark:bg-neutral-700 rounded-full h-2">
                                        <div class="h-2 rounded-full {{ $data['rate'] >= 80 ? 'bg-green-500' : ($data['rate'] >= 50 ? 'bg-yellow-500' : 'bg-red-500') }} attendance-bar"
                                             data-width="{{ $data['rate'] }}"></div>
                                    </div>
                                    <span class="text-xs font-semibold {{ $data['rate'] >= 80 ? 'text-green-600' : ($data['rate'] >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                        {{ $data['rate'] }}%
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Team Stats -->
        <div class="grid grid-cols-4 gap-4">
            @php
                $totalSessions = $report->sum('total');
                $totalPresent = $report->sum('present');
                $totalLate = $report->sum('late');
                $totalAbsent = $report->sum('absent');
                $overallRate = $totalSessions > 0 ? round((($totalPresent + $totalLate) / $totalSessions) * 100, 1) : 0;
            @endphp
            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 text-center">
                <p class="text-3xl font-bold">{{ $totalSessions }}</p>
                <p class="text-sm text-neutral-500">Total Attendance Records</p>
            </div>
            <div class="rounded-xl border border-green-200 dark:border-green-700 bg-green-50 dark:bg-green-900/20 p-4 text-center">
                <p class="text-3xl font-bold text-green-600">{{ $totalPresent }}</p>
                <p class="text-sm text-green-700">Present</p>
            </div>
            <div class="rounded-xl border border-red-200 dark:border-red-700 bg-red-50 dark:bg-red-900/20 p-4 text-center">
                <p class="text-3xl font-bold text-red-600">{{ $totalAbsent }}</p>
                <p class="text-sm text-red-700">Absent</p>
            </div>
            <div class="rounded-xl border border-blue-200 dark:border-blue-700 bg-blue-50 dark:bg-blue-900/20 p-4 text-center">
                <p class="text-3xl font-bold text-blue-600">{{ $overallRate }}%</p>
                <p class="text-sm text-blue-700">Team Attendance Rate</p>
            </div>
        </div>
    </div>
</x-layouts.app>
