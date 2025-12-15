<x-layouts.auth :title="__('Floor 1 | Café PC Login')">
    <div class="rounded-2xl border border-neutral-200 bg-white/80 p-6 shadow-xl backdrop-blur dark:border-neutral-700 dark:bg-neutral-900/80">
        <div class="space-y-1 text-center">
            <p class="text-xs uppercase tracking-[0.2em] text-cyan-500">Floor 1 · Customer</p>
            <h1 class="text-2xl font-semibold text-neutral-900 dark:text-white">Café PC Login</h1>
            <p class="text-sm text-neutral-500">Enter the credentials provided by the staff.</p>
        </div>

        <!-- Customer Login Form -->
        <form id="floor1-login-form" class="mt-6 space-y-4">
            @csrf
            <div class="space-y-2">
                <label class="block text-xs font-semibold text-neutral-600 dark:text-neutral-200">Username</label>
                <input name="username" type="text" required autocomplete="off"
                    class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm text-neutral-900 shadow-sm focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/30 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white" 
                    placeholder="e.g., PC1 or your username" />
            </div>
            <div class="space-y-2">
                <label class="block text-xs font-semibold text-neutral-600 dark:text-neutral-200">Temporary Password</label>
                <input name="password" type="text" required autocomplete="off"
                    class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm font-mono tracking-wider text-neutral-900 shadow-sm focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/30 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white" 
                    placeholder="Enter the password from staff" />
            </div>
            <div class="space-y-2">
                <label class="block text-xs font-semibold text-neutral-600 dark:text-neutral-200">PC Number</label>
                <input name="pc_number" type="number" min="1" max="21" required
                    class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm text-neutral-900 shadow-sm focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/30 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white" 
                    placeholder="Your assigned PC number" />
            </div>
            <button type="submit"
                class="w-full rounded-lg bg-cyan-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-cyan-700 transition">Start Session</button>
        </form>

        <div class="mt-6 rounded-lg border border-neutral-200 bg-neutral-50 p-4 text-sm dark:border-neutral-700 dark:bg-neutral-800" id="floor1-session-panel" hidden>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-neutral-500">Status</p>
                    <p class="text-sm font-semibold text-emerald-600">Session Active</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-neutral-500">PC</p>
                    <p class="text-sm font-semibold" id="floor1-pc-label">PC --</p>
                </div>
            </div>
            <div class="mt-2 text-center">
                <p class="text-xs text-neutral-500">Customer</p>
                <p class="text-sm font-semibold" id="floor1-customer-name">--</p>
            </div>
            <div class="mt-3 grid grid-cols-2 gap-3 text-xs">
                <div class="rounded bg-white px-3 py-2 shadow-sm dark:bg-neutral-900">
                    <p class="text-[11px] text-neutral-500">Elapsed Time</p>
                    <p class="text-lg font-mono text-emerald-600" id="floor1-timer">00:00:00</p>
                </div>
                <div class="rounded bg-white px-3 py-2 shadow-sm dark:bg-neutral-900">
                    <p class="text-[11px] text-neutral-500">Remaining</p>
                    <p class="text-lg font-mono text-blue-600" id="floor1-remaining">--</p>
                </div>
            </div>
            <button id="floor1-logout-btn"
                class="mt-4 w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-red-700 transition">End Session</button>
            <p class="mt-3 text-[11px] text-neutral-500">Time updates in real-time. Session ends automatically when time expires.</p>
        </div>

        <p class="mt-4 text-center text-[11px] text-neutral-500">Cyber Café Mode · Live billing & time tracking</p>
    </div>

    @vite(['resources/js/client-floor1-login.js'])
</x-layouts.auth>
