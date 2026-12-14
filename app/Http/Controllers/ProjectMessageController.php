<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectMessageController extends Controller
{
    // Check Workspace Access
    private function authorizeMembership(Request $request, Project $project): void
    {
        $userId = $request->user()?->id;

        abort_if($userId === null, 403);

        $isOwner = $project->user_id == $userId;

        $isMember = $project->members()
            ->where('users.id', $userId)
            ->exists();

        abort_unless(
            $isOwner || $isMember,
            403,
            'You do not have access to this project chat.'
        );
    }

    // Get Project Messages
    public function index(Request $request, Project $project)
    {
        $this->authorizeMembership($request, $project);

        $messages = $project->messages()
            ->with('user:id,name,avatar')
            ->orderByDesc('id')
            ->limit(100)
            ->get()
            ->reverse()
            ->values()
            ->map(function ($message) use ($request) {

                return $this->formatMessage(
                    $message,
                    $request->user()->id
                );

            });

        return response()->json([
            'messages' => $messages,
        ])->header('Cache-Control', 'no-store');
    }

    // Send Project Message
    public function store(Request $request, Project $project)
    {
        $this->authorizeMembership($request, $project);

        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $message = DB::transaction(function () use (
            $request,
            $project,
            $validated
        ) {

            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($project->id);

            $this->authorizeMembership($request, $project);

            return $project->messages()->create([
                'user_id' => $request->user()->id,
                'message' => trim($validated['message']),
            ]);

        });

        $message->load('user:id,name,avatar');

        return response()->json([
            'success' => true,
            'message' => $this->formatMessage(
                $message,
                $request->user()->id
            ),
        ], 201);
    }

    // Format Message Response
    private function formatMessage(
        ProjectMessage $message,
        int $currentUserId
    ): array
    {
        return [
            'id' => $message->id,
            'user_id' => $message->user_id,
            'sender_name' => $message->user?->name ?? 'Unknown user',
            'sender_avatar' => $message->user?->avatar,
            'message' => $message->message,
            'is_mine' => $message->user_id == $currentUserId,
            'created_at' => $message->created_at?->toIso8601String(),
        ];
    }
}
