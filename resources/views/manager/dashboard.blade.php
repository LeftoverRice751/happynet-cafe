<x-layouts.app :title="__('Manager Dashboard')">
    <div class="space-y-6" data-page="manager-dashboard" data-dashboard="manager">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">Revenue Analytics</h1>
                <p class="text-sm text-neutral-500">Happy Net Cafe performance overview</p>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-xs text-neutral-400" id="last-updated-manager">Updated now</span>
                <a href="{{ route('manager.reports.daily') }}" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition">
                    📄 Daily Report
                </a>
                <a href="{{ route('manager.reports.monthly') }}" class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition">
                    📊 Monthly Report
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <!-- Today's Revenue -->
            <div class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-neutral-500">Today's Revenue</span>
                    <span class="rounded-full bg-emerald-100 p-2 text-emerald-600 dark:bg-emerald-900 dark:text-emerald-400">
                        💰
                    </span>
                </div>
                <div class="mt-2">
                    <span class="text-3xl font-bold text-neutral-900 dark:text-white">₱{{ number_format($todayRevenue, 2) }}</span>
                </div>
                <div class="mt-1 text-xs text-neutral-500">{{ $todaySessions }} sessions today</div>
            </div>

            <!-- This Month's Revenue -->
            <div class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-neutral-500">Monthly Revenue</span>
                    <span class="rounded-full bg-blue-100 p-2 text-blue-600 dark:bg-blue-900 dark:text-blue-400">
                        📈
                    </span>
                </div>
                <div class="mt-2">
                    <span class="text-3xl font-bold text-neutral-900 dark:text-white">₱{{ number_format($monthRevenue, 2) }}</span>
                </div>
                <div class="mt-1 text-xs text-neutral-500">{{ $monthSessions }} sessions this month</div>
            </div>

            <!-- Active Sessions -->
            <div class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-neutral-500">Active Sessions</span>
                    <span class="rounded-full bg-amber-100 p-2 text-amber-600 dark:bg-amber-900 dark:text-amber-400">
                        🖥️
                    </span>
                </div>
                <div class="mt-2">
                    <span class="text-3xl font-bold text-neutral-900 dark:text-white" id="stat-active-customers">{{ $activeSessions }}</span>
                </div>
                <div class="mt-1 text-xs text-neutral-500">Floor 1 PCs in use</div>
            </div>

            <!-- Pro Gamer Sessions -->
            <div class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-neutral-500">Bootcamp Sessions</span>
                    <span class="rounded-full bg-purple-100 p-2 text-purple-600 dark:bg-purple-900 dark:text-purple-400">
                        🎮
                    </span>
                </div>
                <div class="mt-2">
                    <span class="text-3xl font-bold text-neutral-900 dark:text-white" id="stat-active-gamers">{{ $activeGamerSessions }}</span>
                </div>
                <div class="mt-1 text-xs text-neutral-500">Floor 2 pro gamers active</div>
            </div>
        </div>

        <!-- Revenue Chart -->
        <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">Revenue Trend (Last 30 Days)</h2>
            </div>
            <div class="h-80">
                <canvas id="revenueChart" 
                    data-labels='@json($chartLabels)' 
                    data-values='@json($chartData)'></canvas>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
            <h3 class="text-lg font-semibold text-neutral-900 dark:text-white mb-4">Quick Actions</h3>
            <div class="grid gap-4 md:grid-cols-2">
                <a href="{{ route('manager.reports.daily') }}" class="flex items-center justify-between rounded-lg border border-neutral-200 p-4 hover:bg-neutral-50 dark:border-neutral-700 dark:hover:bg-neutral-800 transition">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">📄</span>
                        <div>
                            <div class="font-semibold text-neutral-900 dark:text-white">Daily Sales Report</div>
                            <div class="text-xs text-neutral-500">View and print today's transactions</div>
                        </div>
                    </div>
                    <span class="text-neutral-400">→</span>
                </a>
                <a href="{{ route('manager.reports.monthly') }}" class="flex items-center justify-between rounded-lg border border-neutral-200 p-4 hover:bg-neutral-50 dark:border-neutral-700 dark:hover:bg-neutral-800 transition">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">📊</span>
                        <div>
                            <div class="font-semibold text-neutral-900 dark:text-white">Monthly Sales Report</div>
                            <div class="text-xs text-neutral-500">View monthly summary and trends</div>
                        </div>
                    </div>
                    <span class="text-neutral-400">→</span>
                </a>
            </div>
        </div>
    </div>

    @vite(['resources/js/manager-analytics.js'])
</x-layouts.app>
