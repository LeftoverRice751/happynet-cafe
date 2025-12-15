<div class="p-6 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">Team Players</h2>
            <p class="text-xs text-neutral-500">{{ \App\Models\ProPlayer::TEAM_NAME }} roster management</p>
        </div>
        <span class="text-sm text-neutral-500">{{ $players->count() }} players</span>
    </div>

    <!-- Add Player Form -->
    <div class="rounded-lg border border-green-200 bg-green-50 p-4 dark:border-green-800 dark:bg-green-900/20">
        <h3 class="text-sm font-semibold text-green-800 dark:text-green-300 mb-3">Add New Player</h3>
        <form method="POST" action="{{ route('supervisor.players.store') }}" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-green-700 dark:text-green-300">Gamer Name *</label>
                <input name="gamer_name" required placeholder="e.g. John Doe"
                    class="w-full rounded border border-green-300 bg-white px-2 py-1.5 text-sm dark:border-green-700 dark:bg-neutral-800" />
            </div>
            <div>
                <label class="block text-xs font-medium text-green-700 dark:text-green-300">Gamer Tag * (unique)</label>
                <input name="gamer_tag" required placeholder="e.g. ProGamer#123"
                    class="w-full rounded border border-green-300 bg-white px-2 py-1.5 text-sm dark:border-green-700 dark:bg-neutral-800" />
            </div>
            <div>
                <label class="block text-xs font-medium text-green-700 dark:text-green-300">Role *</label>
                <select name="role" required
                    class="w-full rounded border border-green-300 bg-white px-2 py-1.5 text-sm dark:border-green-700 dark:bg-neutral-800">
                    <option value="" disabled selected>Select role</option>
                    @foreach(\App\Models\ProPlayer::ROLES as $role)
                        <option value="{{ $role }}">{{ $role }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-green-700 dark:text-green-300">Contact Number</label>
                <input name="contact_number" type="tel" placeholder="Optional"
                    class="w-full rounded border border-green-300 bg-white px-2 py-1.5 text-sm dark:border-green-700 dark:bg-neutral-800" />
            </div>
            <div>
                <label class="block text-xs font-medium text-green-700 dark:text-green-300">Email</label>
                <input name="email" type="email" placeholder="Optional"
                    class="w-full rounded border border-green-300 bg-white px-2 py-1.5 text-sm dark:border-green-700 dark:bg-neutral-800" />
            </div>
            <div>
                <label class="block text-xs font-medium text-green-700 dark:text-green-300">Profile Photo</label>
                <input name="profile_photo" type="file" accept="image/*"
                    class="w-full rounded border border-green-300 bg-white px-2 py-1 text-sm dark:border-green-700 dark:bg-neutral-800" />
            </div>
            <div class="md:col-span-2 flex items-end">
                <button type="submit" class="rounded bg-green-600 px-6 py-1.5 text-sm font-semibold text-white hover:bg-green-700 transition">
                    Add Player
                </button>
            </div>
        </form>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700 dark:border-green-800 dark:bg-green-900/30 dark:text-green-400">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700 dark:border-red-800 dark:bg-red-900/30 dark:text-red-400">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Players Grid -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($players as $player)
            <div class="rounded-lg border border-neutral-200 bg-white p-4 dark:border-neutral-700 dark:bg-neutral-800 relative group">
                <div class="flex items-start gap-3">
                    <!-- Avatar -->
                    <div class="shrink-0">
                        @if($player->profile_photo)
                            <img src="{{ Storage::url($player->profile_photo) }}" alt="{{ $player->gamer_name }}"
                                class="w-14 h-14 rounded-full object-cover border-2 border-neutral-200 dark:border-neutral-600">
                        @else
                            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white font-bold text-lg">
                                {{ strtoupper(substr($player->gamer_name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    
                    <!-- Info -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <h4 class="font-semibold text-neutral-900 dark:text-white truncate">{{ $player->gamer_name }}</h4>
                            @if($player->status === 'active')
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            @else
                                <span class="w-2 h-2 rounded-full bg-neutral-300"></span>
                            @endif
                        </div>
                        <p class="text-sm text-amber-600 font-mono">{{ $player->gamer_tag }}</p>
                        <div class="mt-1 flex items-center gap-2">
                            <span class="inline-flex items-center rounded bg-blue-100 px-2 py-0.5 text-[10px] font-semibold text-blue-700 dark:bg-blue-900/50 dark:text-blue-400">
                                {{ $player->role }}
                            </span>
                            <span class="text-[10px] text-neutral-500">
                                {{ $player->attendance_rate }}% attendance
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-3 pt-3 border-t border-neutral-100 dark:border-neutral-700 flex items-center justify-between">
                    <div class="text-[11px] text-neutral-500">
                        @if($player->contact_number)
                            📱 {{ $player->contact_number }}
                        @endif
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" 
                            class="text-xs text-blue-600 hover:text-blue-800 dark:text-blue-400"
                            data-edit-player="{{ $player->id }}"
                            data-player-name="{{ $player->gamer_name }}"
                            data-player-tag="{{ $player->gamer_tag }}"
                            data-player-role="{{ $player->role }}"
                            data-player-contact="{{ $player->contact_number }}"
                            data-player-email="{{ $player->email }}"
                            data-player-status="{{ $player->status }}"
                            data-player-notes="{{ $player->notes }}">
                            Edit
                        </button>
                        <form method="POST" action="{{ route('supervisor.players.destroy', $player) }}"
                            data-delete-form>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:text-red-800 dark:text-red-400">
                                Remove
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="md:col-span-3 text-center py-12">
                <svg class="mx-auto h-16 w-16 text-neutral-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <p class="mt-4 text-neutral-500">No players yet. Add your first team member above.</p>
            </div>
        @endforelse
    </div>

    <!-- Edit Player Modal -->
    <div id="edit-player-modal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/50" data-close-modal></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white dark:bg-neutral-800 rounded-xl shadow-2xl w-full max-w-md p-6 relative">
                <h3 class="text-lg font-semibold mb-4">Edit Player</h3>
                <form id="edit-player-form" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-medium">Gamer Name</label>
                            <input name="gamer_name" id="edit-gamer-name" required
                                class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-700 dark:border-neutral-600" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium">Gamer Tag</label>
                            <input name="gamer_tag" id="edit-gamer-tag" required
                                class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-700 dark:border-neutral-600" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium">Role</label>
                            <select name="role" id="edit-role" required
                                class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-700 dark:border-neutral-600">
                                @foreach(\App\Models\ProPlayer::ROLES as $role)
                                    <option value="{{ $role }}">{{ $role }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium">Status</label>
                            <select name="status" id="edit-status" required
                                class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-700 dark:border-neutral-600">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="benched">Benched</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium">Contact Number</label>
                            <input name="contact_number" id="edit-contact"
                                class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-700 dark:border-neutral-600" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium">Email</label>
                            <input name="email" id="edit-email" type="email"
                                class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-700 dark:border-neutral-600" />
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" data-close-modal class="px-4 py-2 text-sm text-neutral-600 hover:text-neutral-800">Cancel</button>
                        <button type="submit" class="px-4 py-2 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
