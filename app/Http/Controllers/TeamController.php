<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{ 

     // Display all team members
    public function index()
    {
        $teamMembers = Team::all();
        return view('admin.team.index', compact('teamMembers'));
    }

    // Show the form to create a new team member
    public function create()
    {
        return view('admin.team.create');
    }

    // Store a new team member
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'image' => 'nullable|image|max:5120', // Max 5MB
            'interests_or_hobbies' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('team', 'public');
        }

        $team = Team::create($validated);

        return redirect()->route('team.edit', $team->id)->with('success', 'Team member added successfully.');
    }

    // Show the form to edit a team member
    public function edit($id)
    {
        $team = Team::findOrFail($id);
        return view('admin.team.edit', compact('team'));
    }

    // Update a team member
    public function update(Request $request, $id)
    {
        $team = Team::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'image' => 'nullable|image|max:5120', // Max 5MB
            'interests_or_hobbies' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            if ($team->image) {
                Storage::disk('public')->delete($team->image);
            }
            $validated['image'] = $request->file('image')->store('team', 'public');
        }

        $team->update($validated);

        return redirect()->route('team.edit', $team->id)->with('success', 'Team member updated successfully.');
    }

    // Delete a team member
    public function destroy($id)
    {
        $team = Team::findOrFail($id);
        
        if ($team->image) {
            Storage::disk('public')->delete($team->image);
        }
        $team->delete();

        return redirect()->route('team.index')->with('success', 'Team member deleted successfully.');
    }
}
