<?php

namespace App\Http\Controllers;

use App\Models\User;

class ProfileController extends Controller
{
    // Display authenticated user's profile
    public function index()
    {
        $user = auth()->user();

        $user->load(['projects', 'joinedProjects']);

        $projects = $user->projects
            ->concat($user->joinedProjects)
            ->unique('id')
            ->values();

        return view('page.profile', [
            'user' => $user,
            'projects' => $projects,
            'isOwnProfile' => true,
        ]);
    }

    // Display another user's profile
    public function show($id)
    {
        $user = User::with(['projects', 'joinedProjects'])
            ->findOrFail($id);

        $projects = $user->projects
            ->concat($user->joinedProjects)
            ->unique('id')
            ->values();

        return view('page.profile', [
            'user' => $user,
            'projects' => $projects,
            'isOwnProfile' => auth()->id() === $user->id,
        ]);
    }
    
    public function update(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'bio' => ['nullable', 'string', 'max:300'],
            'interests' => ['nullable', 'array', 'max:5'],
            'interests.*' => ['required', 'string', 'max:50', 'distinct'],
            'university' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'major' => ['nullable', 'string', 'max:255'],
        ]);

        $user = auth()->user();

        $user->update([
            'bio' => $validated['bio'] ?? null,
            'interests' => $validated['interests'] ?? [],
            'university' => $validated['university'] ?? null,
            'location' => $validated['location'] ?? null,
            'major' => $validated['major'] ?? null,
        ]);

        return redirect()
            ->route('profile')
            ->with('success', 'Profile updated successfully.');
    }
}
