<x-layouts.app :title="__('Happy Net Team - Players')">
    <div class="p-4 space-y-6">
        <!-- Header with Team Name -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-blue-600">🎮 {{ $teamName }}</h1>
                <p class="text-sm text-neutral-500">{{ $gameName }} Professional Players</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('supervisor.schedules.index') }}" class="rounded bg-neutral-200 dark:bg-neutral-700 px-4 py-2 text-sm font-medium hover:bg-neutral-300">
                    📅 Schedules
                </a>
                <a href="{{ route('supervisor.attendance.report') }}" class="rounded bg-neutral-200 dark:bg-neutral-700 px-4 py-2 text-sm font-medium hover:bg-neutral-300">
                    📊 Attendance Report
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded bg-green-100 border border-green-300 text-green-800 px-4 py-2 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Add Player Form -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
            <h2 class="text-lg font-semibold mb-4">Add New Player</h2>
            <form method="POST" action="{{ route('supervisor.players.store') }}" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium mb-1">Real Name *</label>
                    <input name="gamer_name" type="text" required 
                           class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-800 dark:border-neutral-600"
                           placeholder="Juan Dela Cruz">
                    @error('gamer_name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">In-Game Name (IGN) *</label>
                    <input name="gamer_tag" type="text" required 
                           class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-800 dark:border-neutral-600"
                           placeholder="xX_ProPlayer_Xx">
                    @error('gamer_tag') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Role in {{ $gameName }}</label>
                    <select name="role" class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-800 dark:border-neutral-600">
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role }}">{{ $role }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Contact Number</label>
                    <input name="contact_number" type="text" 
                           class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-800 dark:border-neutral-600"
                           placeholder="09123456789">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Email</label>
                    <input name="email" type="email" 
                           class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-800 dark:border-neutral-600"
                           placeholder="player@email.com">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Profile Photo</label>
                    <input name="profile_photo" type="file" accept="image/*"
                           class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-800 dark:border-neutral-600">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-medium mb-1">Notes</label>
                    <textarea name="notes" rows="2" 
                              class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-800 dark:border-neutral-600"
                              placeholder="Additional notes about the player..."></textarea>
                </div>
                <div class="md:col-span-3 flex justify-end">
                    <button type="submit" class="rounded bg-blue-600 px-6 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                        ➕ Add Player
                    </button>
                </div>
            </form>
        </div>

        <!-- Players Grid -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
            <h2 class="text-lg font-semibold mb-4">Team Roster ({{ $players->count() }} players)</h2>
            
            @if($players->isEmpty())
                <div class="text-center py-8 text-neutral-500">
                    <p class="text-4xl mb-2">👤</p>
                    <p>No players yet. Add your first player above!</p>
                </div>
            @else
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($players as $player)
                        <div class="rounded-lg border border-neutral-200 dark:border-neutral-600 p-4 relative {{ $player->status !== 'active' ? 'opacity-60' : '' }}">
                            <!-- Status Badge -->
                            <span class="absolute top-2 right-2 text-xs font-medium px-2 py-0.5 rounded
                                {{ $player->status === 'active' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $player->status === 'benched' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $player->status === 'inactive' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ ucfirst($player->status) }}
                            </span>
                            
                            <div class="flex items-start gap-3">
                                <!-- Profile Photo -->
                                <div class="w-16 h-16 rounded-full bg-neutral-200 dark:bg-neutral-700 flex items-center justify-center overflow-hidden">
                                    @if($player->profile_photo)
                                        <img src="{{ Storage::url($player->profile_photo) }}" alt="{{ $player->gamer_name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-2xl">🎮</span>
                                    @endif
                                </div>
                                
                                <div class="flex-1">
                                    <h3 class="font-semibold">{{ $player->gamer_name }}</h3>
                                    <p class="text-sm text-blue-600 font-medium">{{ $player->gamer_tag }}</p>
                                    @if($player->role)
                                        <span class="inline-block mt-1 text-xs bg-neutral-100 dark:bg-neutral-700 px-2 py-0.5 rounded">
                                            {{ $player->role }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="mt-3 text-xs text-neutral-500 space-y-1">
                                @if($player->contact_number)
                                    <p>📱 {{ $player->contact_number }}</p>
                                @endif
                                @if($player->email)
                                    <p>📧 {{ $player->email }}</p>
                                @endif
                                <p>📊 Attendance: {{ $player->attendance_rate }}%</p>
                            </div>
                            
                            <!-- Actions -->
                            <div class="mt-3 flex gap-2">
                                <button type="button"
                                        data-edit-player="{{ $player->id }}"
                                        data-player-data="{{ json_encode($player) }}"
                                        class="flex-1 rounded bg-neutral-100 dark:bg-neutral-700 px-3 py-1.5 text-xs font-medium hover:bg-neutral-200">
                                    ✏️ Edit
                                </button>
                                <form method="POST" action="{{ route('supervisor.players.destroy', $player) }}"
                                      data-delete-form
                                      data-player-name="{{ $player->gamer_name }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded bg-red-100 text-red-700 px-3 py-1.5 text-xs font-medium hover:bg-red-200">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Edit Player Modal -->
    <div id="edit-player-modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div class="bg-white dark:bg-neutral-800 rounded-xl p-6 w-full max-w-lg mx-4">
            <h3 class="text-lg font-semibold mb-4">Edit Player</h3>
            <form id="edit-player-form" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-xs font-medium mb-1">Real Name *</label>
                        <input name="gamer_name" id="edit-gamer-name" type="text" required 
                               class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-700 dark:border-neutral-600">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">IGN *</label>
                        <input name="gamer_tag" id="edit-gamer-tag" type="text" required 
                               class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-700 dark:border-neutral-600">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Role</label>
                        <select name="role" id="edit-role" class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-700 dark:border-neutral-600">
                            <option value="">Select Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role }}">{{ $role }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Status</label>
                        <select name="status" id="edit-status" required class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-700 dark:border-neutral-600">
                            <option value="active">Active</option>
                            <option value="benched">Benched</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Contact</label>
                        <input name="contact_number" id="edit-contact" type="text" 
                               class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-700 dark:border-neutral-600">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Email</label>
                        <input name="email" id="edit-email" type="email" 
                               class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-700 dark:border-neutral-600">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium mb-1">Profile Photo</label>
                        <input name="profile_photo" type="file" accept="image/*"
                               class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-700 dark:border-neutral-600">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium mb-1">Notes</label>
                        <textarea name="notes" id="edit-notes" rows="2" 
                                  class="w-full rounded border px-3 py-2 text-sm dark:bg-neutral-700 dark:border-neutral-600"></textarea>
                    </div>
                </div>
                <div class="flex gap-2 justify-end">
                    <button type="button" id="close-edit-modal" class="rounded bg-neutral-200 dark:bg-neutral-600 px-4 py-2 text-sm">
                        Cancel
                    </button>
                    <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-sm font-semibold text-white">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    @vite(['resources/js/supervisor-players.js'])
</x-layouts.app>
