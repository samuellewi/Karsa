<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Connection;
use Illuminate\Http\Request;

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

        $connections = $this->getConnections($user);

        return view('page.profile', [
            'user' => $user,
            'projects' => $projects,
            'connections' => $connections,
            'connectionStatus' => null,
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

        $connections = $this->getConnections($user);

        $connectionStatus = Connection::where(function ($query) use ($user) {
            $query->where('sender_id', auth()->id())
                ->where('receiver_id', $user->id);
        })
        ->orWhere(function ($query) use ($user) {
            $query->where('sender_id', $user->id)
                ->where('receiver_id', auth()->id());
        })
        ->value('status');

        return view('page.profile', [
            'user' => $user,
            'projects' => $projects,
            'connections' => $connections,
            'connectionStatus' => $connectionStatus,
            'isOwnProfile' => auth()->id() === $user->id,
        ]);
    }

    // Get accepted connections from both directions
    private function getConnections(User $user)
    {
        $sent = $user->sentConnections()
            ->where('status', 'accepted')
            ->with('receiver')
            ->get()
            ->pluck('receiver');

        $received = $user->receivedConnections()
            ->where('status', 'accepted')
            ->with('sender')
            ->get()
            ->pluck('sender');

        return $sent
            ->concat($received)
            ->filter()
            ->unique('id')
            ->values();
    }

    // Update authenticated user's profile
    public function update(Request $request)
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
