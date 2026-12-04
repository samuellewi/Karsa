<?php

namespace App\Http\Controllers;

use App\Models\Forum;
use App\Models\ForumInvitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ForumInvitationController extends Controller
{
    // Check invitation management permission
    private function canManageInvitations(Forum $forum, int $userId): bool
    {
        return $forum->user_id == $userId ||
            $forum->memberships()
                ->where('user_id', $userId)
                ->where('role', 'moderator')
                ->exists();
    }

    // Search users who can be invited
    public function searchUsers(Request $request, Forum $forum)
    {
        abort_unless(
            $this->canManageInvitations($forum, $request->user()->id),
            403
        );

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($validated['search'] ?? '');

        $users = User::query()
            ->select('id', 'name', 'major')
            ->where('id', '!=', $request->user()->id)
            ->whereNotIn('id', $forum->memberships()->select('user_id'))
            ->whereNotIn('id', $forum->invitations()
                ->where('status', 'pending')
                ->select('user_id'))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'ilike', "%{$search}%")
                        ->orWhere('major', 'ilike', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->limit(10)
            ->get();

        return response()->json($users);
    }

    // Send invitation
    public function store(Request $request, Forum $forum)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        DB::transaction(function () use ($request, $forum, $validated) {
            $forum = Forum::query()
                ->lockForUpdate()
                ->findOrFail($forum->id);

            abort_unless(
                $this->canManageInvitations($forum, $request->user()->id),
                403
            );

            $recipientId = $validated['user_id'];

            abort_if(
                $forum->memberships()
                    ->where('user_id', $recipientId)
                    ->exists(),
                422,
                'This user is already a member.'
            );

            $invitation = $forum->invitations()
                ->where('user_id', $recipientId)
                ->first();

            abort_if(
                $invitation && $invitation->status === 'pending',
                422,
                'An invitation is already pending.'
            );

            $forum->invitations()->updateOrCreate(
                ['user_id' => $recipientId],
                [
                    'invited_by' => $request->user()->id,
                    'status' => 'pending',
                ]
            );
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Invitation successfully sent!',
            ], 201);
        }

        return back()->with('success', 'Invitation successfully sent!');
    }

    // Accept invitation
    public function accept(Request $request, ForumInvitation $invitation)
    {
        abort_unless(
            $invitation->user_id == $request->user()->id,
            403
        );

        DB::transaction(function () use ($request, $invitation) {
            $forum = Forum::query()
                ->lockForUpdate()
                ->findOrFail($invitation->forum_id);

            $invitation = ForumInvitation::query()
                ->lockForUpdate()
                ->findOrFail($invitation->id);

            abort_unless($invitation->status === 'pending', 409);

            $forum->memberships()->firstOrCreate(
                ['user_id' => $request->user()->id],
                ['role' => 'member']
            );

            $invitation->update([
                'status' => 'accepted',
            ]);
        });

        return redirect()
            ->route('forum.show', $invitation->forum_id)
            ->with('success', 'You have successfully joined the community!');
    }

    // Decline invitation
    public function decline(Request $request, ForumInvitation $invitation)
    {
        abort_unless(
            $invitation->user_id == $request->user()->id,
            403
        );

        DB::transaction(function () use ($invitation) {
            $invitation = ForumInvitation::query()
                ->lockForUpdate()
                ->findOrFail($invitation->id);

            abort_unless($invitation->status === 'pending', 409);

            $invitation->update([
                'status' => 'declined',
            ]);
        });

        return back()->with('success', 'Invitation declined.');
    }

    // Cancel invitation
    public function cancel(Request $request, ForumInvitation $invitation)
    {
        DB::transaction(function () use ($request, $invitation) {
            $forum = Forum::query()
                ->lockForUpdate()
                ->findOrFail($invitation->forum_id);

            abort_unless(
                $this->canManageInvitations($forum, $request->user()->id),
                403
            );

            $invitation = ForumInvitation::query()
                ->lockForUpdate()
                ->findOrFail($invitation->id);

            abort_unless($invitation->status === 'pending', 409);

            $invitation->update([
                'status' => 'cancelled',
            ]);
        });

        return back()->with('success', 'Invitation cancelled.');
    }
}
