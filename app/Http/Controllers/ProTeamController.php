<?php

namespace App\Http\Controllers;

use App\Models\ProTeam;
use Illuminate\Http\Request;

class ProTeamController extends Controller
{
    public function index()
    {
        $teams = ProTeam::orderBy('team_name')->get();

        return view('supervisor.pro-teams.index', [
            'teams' => $teams,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'team_name' => ['required', 'string', 'max:255', 'unique:pro_team,team_name'],
            'coach_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        ProTeam::create($validated);

        return back()->with('success', 'Team created successfully.');
    }

    public function update(Request $request, ProTeam $proTeam)
    {
        $validated = $request->validate([
            'team_name' => ['required', 'string', 'max:255', 'unique:pro_team,team_name,' . $proTeam->id],
            'coach_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $proTeam->update($validated);

        return back()->with('success', 'Team updated successfully.');
    }

    public function destroy(ProTeam $proTeam)
    {
        $proTeam->delete();

        return back()->with('success', 'Team deleted successfully.');
    }
}
