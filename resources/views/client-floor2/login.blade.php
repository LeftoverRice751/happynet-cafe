<x-layouts.auth :title="__('Floor 2 | Pro Player Login')">
    <div class="rounded-2xl border border-neutral-200 bg-white/80 p-6 shadow-xl backdrop-blur dark:border-neutral-700 dark:bg-neutral-900/80">
        <div class="space-y-1 text-center">
            <p class="text-xs uppercase tracking-[0.2em] text-amber-500">Floor 2 · {{ \App\Models\ProPlayer::TEAM_NAME }}</p>
            <h1 class="text-2xl font-semibold text-neutral-900 dark:text-white">Pro Player Login</h1>
            <p class="text-sm text-neutral-500">Enter your gamer tag to unlock a bootcamp PC.</p>
        </div>

        <form id="floor2-login-form" class="mt-6 space-y-4">
            @csrf
            <div class="space-y-2">
                <label class="block text-xs font-semibold text-neutral-600 dark:text-neutral-200">Gamer Tag</label>
                <input name="gamer_tag" required placeholder="e.g. ProGamer#123"
                    class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm text-neutral-900 shadow-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white" />
                <p class="text-[11px] text-neutral-400">Your unique gamer tag registered by the supervisor.</p>
            </div>
            <div class="space-y-2">
                <label class="block text-xs font-semibold text-neutral-600 dark:text-neutral-200">PC Number (1-10)</label>
                <div class="grid grid-cols-5 gap-2">
                    @for($i = 1; $i <= 10; $i++)
                        <label class="pc-select-label">
                            <input type="radio" name="pc_number" value="{{ $i }}" class="peer hidden" required />
                            <div class="flex items-center justify-center rounded-lg border border-neutral-300 bg-white px-3 py-3 text-sm font-semibold text-neutral-700 cursor-pointer transition peer-checked:border-amber-500 peer-checked:bg-amber-500 peer-checked:text-white hover:border-amber-400 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-300 dark:hover:border-amber-400">
                                PC {{ $i }}
                            </div>
                        </label>
                    @endfor
                </div>
            </div>
            <button type="submit"
                class="w-full rounded-lg bg-amber-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-amber-700 transition">
                🎮 Unlock PC
            </button>
        </form>

        <div id="floor2-error" class="mt-4 hidden rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700 dark:border-red-800 dark:bg-red-900/30 dark:text-red-400"></div>

        <div class="mt-6 rounded-lg border border-neutral-200 bg-neutral-50 p-4 text-sm dark:border-neutral-700 dark:bg-neutral-800" id="floor2-session-panel" hidden>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-neutral-500">Player</p>
                    <p class="text-sm font-semibold" id="floor2-player-name">--</p>
                    <p class="text-[11px] text-neutral-400" id="floor2-player-role">--</p>
                </div>
                <div class="text-center">
                    <p class="text-xs text-neutral-500">Status</p>
                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-400">
                        🟢 Unlocked
                    </span>
                </div>
                <div class="text-right">
                    <p class="text-xs text-neutral-500">PC</p>
                    <p class="text-sm font-semibold" id="floor2-pc-label">PC --</p>
                </div>
            </div>
            <div class="mt-3 grid grid-cols-3 gap-3 text-xs">
                <div class="rounded bg-white px-3 py-2 shadow-sm dark:bg-neutral-900">
                    <p class="text-[11px] text-neutral-500">Session Timer</p>
                    <p class="text-lg font-mono text-amber-600" id="floor2-timer">00:00:00</p>
                </div>
                <div class="rounded bg-white px-3 py-2 shadow-sm dark:bg-neutral-900">
                    <p class="text-[11px] text-neutral-500">Network Ping</p>
                    <p class="text-lg" id="floor2-ping-display"><span class="text-neutral-400">--</span></p>
                </div>
                <div class="rounded bg-white px-3 py-2 shadow-sm dark:bg-neutral-900">
                    <p class="text-[11px] text-neutral-500">Team</p>
                    <p class="text-sm font-semibold text-blue-600" id="floor2-team">{{ \App\Models\ProPlayer::TEAM_NAME }}</p>
                    <p class="text-[10px] text-neutral-400">{{ \App\Models\ProPlayer::GAME_NAME }}</p>
                </div>
            </div>
            <button id="floor2-logout-btn"
                class="mt-4 w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-red-700 transition">
                🔒 Lock PC / Logout
            </button>
            <p class="mt-3 text-center text-[11px] text-neutral-500">Session syncs every 5 seconds. Stay logged in during practice.</p>
        </div>

        <div class="mt-5 border-t border-neutral-200 pt-4 dark:border-neutral-700">
            <p class="text-center text-[11px] text-neutral-400">
                Not registered? Ask your supervisor to add you to the team roster.
            </p>
        </div>
    </div>

    @vite(['resources/js/client-floor2-login.js'])
</x-layouts.auth>
