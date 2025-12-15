<x-layouts.app :title="__('Pro Teams')">
    <div class="p-4 rounded-xl border border-neutral-200 dark:border-neutral-700 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold">Pro Teams</h2>
                <p class="text-xs text-neutral-500">Manage bootcamp teams for Floor 2</p>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded bg-emerald-100 px-4 py-2 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <!-- Create Team Form -->
        <div class="rounded-lg border border-neutral-200 dark:border-neutral-700 p-4">
            <h3 class="text-sm font-semibold mb-3">Add New Team</h3>
            <form method="POST" action="{{ route('supervisor.pro-teams.store') }}" class="grid gap-3 md:grid-cols-4 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-medium mb-1">Team Name</label>
                    <input name="team_name" class="w-full rounded border px-2 py-1 text-sm" required>
                    @error('team_name')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Coach Name</label>
                    <input name="coach_name" class="w-full rounded border px-2 py-1 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Notes</label>
                    <input name="notes" class="w-full rounded border px-2 py-1 text-sm">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="rounded bg-blue-600 px-4 py-1.5 text-xs font-semibold text-white">Add Team</button>
                </div>
            </form>
        </div>

        <!-- Teams Table -->
        <div class="overflow-x-auto text-sm">
            <table class="min-w-full border divide-y divide-neutral-200 dark:divide-neutral-700">
                <thead class="bg-neutral-50 dark:bg-neutral-800 text-xs uppercase text-neutral-600 dark:text-neutral-300">
                    <tr>
                        <th class="px-3 py-2 text-left">ID</th>
                        <th class="px-3 py-2 text-left">Team Name</th>
                        <th class="px-3 py-2 text-left">Coach</th>
                        <th class="px-3 py-2 text-left">Notes</th>
                        <th class="px-3 py-2 text-left">Created</th>
                        <th class="px-3 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse($teams as $team)
                        <tr>
                            <td class="px-3 py-2 font-semibold">{{ $team->id }}</td>
                            <td class="px-3 py-2">{{ $team->team_name }}</td>
                            <td class="px-3 py-2">{{ $team->coach_name ?? 'n/a' }}</td>
                            <td class="px-3 py-2 text-xs text-neutral-500">{{ Str::limit($team->notes, 40) ?? 'n/a' }}</td>
                            <td class="px-3 py-2 text-xs text-neutral-500">{{ $team->created_at?->format('M d, Y') }}</td>
                            <td class="px-3 py-2 flex gap-2">
                                <button
                                    type="button"
                                    class="rounded bg-amber-500 px-2 py-1 text-[11px] font-semibold text-white"
                                    onclick="document.getElementById('edit-form-{{ $team->id }}').classList.toggle('hidden')"
                                >Edit</button>
                                <form method="POST" action="{{ route('supervisor.pro-teams.destroy', $team) }}" onsubmit="return confirm('Delete this team?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded bg-red-600 px-2 py-1 text-[11px] font-semibold text-white">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <tr id="edit-form-{{ $team->id }}" class="hidden bg-neutral-50 dark:bg-neutral-800">
                            <td colspan="6" class="px-3 py-3">
                                <form method="POST" action="{{ route('supervisor.pro-teams.update', $team) }}" class="grid gap-3 md:grid-cols-4 text-sm">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block text-xs font-medium mb-1">Team Name</label>
                                        <input name="team_name" value="{{ $team->team_name }}" class="w-full rounded border px-2 py-1 text-sm" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium mb-1">Coach Name</label>
                                        <input name="coach_name" value="{{ $team->coach_name }}" class="w-full rounded border px-2 py-1 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium mb-1">Notes</label>
                                        <input name="notes" value="{{ $team->notes }}" class="w-full rounded border px-2 py-1 text-sm">
                                    </div>
                                    <div class="flex items-end gap-2">
                                        <button type="submit" class="rounded bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white">Save</button>
                                        <button type="button" class="rounded bg-neutral-400 px-3 py-1.5 text-xs font-semibold text-white" onclick="document.getElementById('edit-form-{{ $team->id }}').classList.add('hidden')">Cancel</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-3 text-center text-neutral-500">No teams yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
