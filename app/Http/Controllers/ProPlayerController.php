<?php

namespace App\Http\Controllers;

use App\Models\ProPlayer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProPlayerController extends Controller
{
    /**
     * Display listing of players
     */
    public function index()
    {
        $players = ProPlayer::orderBy('gamer_name')->get();
        
        return view('supervisor.players.index', [
            'players' => $players,
            'roles' => ProPlayer::ROLES,
            'teamName' => ProPlayer::TEAM_NAME,
            'gameName' => ProPlayer::GAME_NAME,
        ]);
    }

    /**
     * Store a new player
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gamer_name' => ['required', 'string', 'max:255'],
            'gamer_tag' => ['required', 'string', 'max:255', 'unique:pro_players,gamer_tag'],
            'role' => ['nullable', 'string', 'in:' . implode(',', ProPlayer::ROLES)],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
            'notes' => ['nullable', 'string'],
            'status' => ['nullable', 'in:active,inactive,benched'],
        ]);

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('player-photos', 'public');
            $validated['profile_photo'] = $path;
        }

        $validated['status'] = $validated['status'] ?? 'active';

        ProPlayer::create($validated);

        return redirect()->route('supervisor.players.index')
            ->with('success', 'Player added to Happy Net Team!');
    }

    /**
     * Show player details
     */
    public function show(ProPlayer $player)
    {
        $player->load(['attendances.schedule']);
        
        return view('supervisor.players.show', [
            'player' => $player,
            'teamName' => ProPlayer::TEAM_NAME,
            'gameName' => ProPlayer::GAME_NAME,
        ]);
    }

    /**
     * Update player
     */
    public function update(Request $request, ProPlayer $player)
    {
        $validated = $request->validate([
            'gamer_name' => ['required', 'string', 'max:255'],
            'gamer_tag' => ['required', 'string', 'max:255', 'unique:pro_players,gamer_tag,' . $player->id],
            'role' => ['nullable', 'string', 'in:' . implode(',', ProPlayer::ROLES)],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
            'notes' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive,benched'],
        ]);

        if ($request->hasFile('profile_photo')) {
            // Delete old photo
            if ($player->profile_photo) {
                Storage::disk('public')->delete($player->profile_photo);
            }
            $path = $request->file('profile_photo')->store('player-photos', 'public');
            $validated['profile_photo'] = $path;
        }

        $player->update($validated);

        return redirect()->route('supervisor.players.index')
            ->with('success', 'Player updated successfully!');
    }

    /**
     * Delete player
     */
    public function destroy(ProPlayer $player)
    {
        if ($player->profile_photo) {
            Storage::disk('public')->delete($player->profile_photo);
        }
        
        $player->delete();

        return redirect()->route('supervisor.players.index')
            ->with('success', 'Player removed from team.');
    }

    /**
     * API: Get all players (for AJAX)
     */
    public function getPlayers()
    {
        $players = ProPlayer::active()->orderBy('gamer_name')->get();
        return response()->json($players);
    }
}
