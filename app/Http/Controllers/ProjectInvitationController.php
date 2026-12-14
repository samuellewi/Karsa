<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectInvitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectInvitationController extends Controller
{
    // Check project ownership
    private function isOwner(Project $project, int $userId): bool
    {
        return $project->user_id == $userId;
    }

    // Check project membership
    private function isMember(Project $project, int $userId): bool
    {
        return $project->members()
            ->where('users.id', $userId)
            ->exists();
    }

    // Check permission to invite or request invitation
    private function canInvite(Project $project, int $userId): bool
    {
        return $this->isOwner($project, $userId)
            || $this->isMember($project, $userId);
    }

    // Check available project capacity
    private function hasAvailableSlots(Project $project): bool
    {
        return (1 + $project->members()->count())
            < $project->max_members;
    }

    // Display all received project invitations
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $receivedInvitations = ProjectInvitation::query()
            ->where('user_id', $userId)
            ->where('status', 'pending')
            ->with([
                'project',
                'inviter:id,name',
                'approver:id,name',
            ])
            ->latest('updated_at')
            ->paginate(10);

        $approvalRequests = ProjectInvitation::query()
            ->where('status', 'pending_approval')
            ->whereHas('project', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->with([
                'project:id,title',
                'inviter:id,name',
                'recipient:id,name',
            ])
            ->latest('updated_at')
            ->paginate(10, ['*'], 'approvals_page');

        return view('page.project-invitations', compact(
            'receivedInvitations',
            'approvalRequests'
        ));
    }

    // Search users who can be invited
    public function searchUsers(Request $request, Project $project)
    {
        abort_unless(
            $this->canInvite($project, $request->user()->id),
            403
        );

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($validated['search'] ?? '');

        if (
            $search === '' ||
            $project->status === 'closed' ||
            !$this->hasAvailableSlots($project)
        ) {
            return response()->json([]);
        }

        $users = User::query()
            ->select('id', 'name', 'major', 'avatar')
            ->where('id', '!=', $project->user_id)
            ->where('id', '!=', $request->user()->id)
            ->whereNotIn(
                'id',
                $project->members()->pluck('users.id')
            )
            ->whereNotIn(
                'id',
                $project->invitations()
                    ->whereIn('status', [
                        'pending',
                        'pending_approval',
                    ])
                    ->select('user_id')
            )
            ->where(function ($query) use ($search) {
                $query->where('name', 'ilike', "%{$search}%")
                    ->orWhere('major', 'ilike', "%{$search}%");
            })
            ->orderBy('name')
            ->limit(10)
            ->get();

        return response()->json($users);
    }

    // Send invitation or submit invitation request
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
        ]);

        $status = DB::transaction(function () use (
            $request,
            $project,
            $validated
        ) {
            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($project->id);

            $senderId = $request->user()->id;
            $recipientId = (int) $validated['user_id'];

            abort_unless(
                $this->canInvite($project, $senderId),
                403
            );

            abort_if(
                $project->status === 'closed',
                422,
                'This project is closed.'
            );

            abort_unless(
                $this->hasAvailableSlots($project),
                422,
                'This project has reached its capacity.'
            );

            abort_if(
                $recipientId == $senderId ||
                $recipientId == $project->user_id,
                422,
                'This user cannot be invited.'
            );

            abort_if(
                $this->isMember($project, $recipientId),
                422,
                'This user is already a project member.'
            );

            $existingInvitation = $project->invitations()
                ->where('user_id', $recipientId)
                ->first();

            abort_if(
                $existingInvitation &&
                in_array($existingInvitation->status, [
                    'pending',
                    'pending_approval',
                ], true),
                422,
                'An invitation is already pending.'
            );

            $isOwner = $this->isOwner($project, $senderId);

            $status = $isOwner
                ? 'pending'
                : 'pending_approval';

            $project->invitations()->updateOrCreate(
                [
                    'user_id' => $recipientId,
                ],
                [
                    'invited_by' => $senderId,
                    'approved_by' => $isOwner ? $senderId : null,
                    'status' => $status,
                ]
            );

            return $status;
        });

        $message = $status === 'pending'
            ? 'Invitation successfully sent!'
            : 'Invitation request submitted for owner approval.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'status' => $status,
            ], 201);
        }

        return back()->with('success', $message);
    }

    // Approve invitation request (owner only)
    public function approve(
        Request $request,
        ProjectInvitation $invitation
    ) {
        DB::transaction(function () use (
            $request,
            $invitation
        ) {
            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($invitation->project_id);

            abort_unless(
                $this->isOwner($project, $request->user()->id),
                403
            );

            $invitation = ProjectInvitation::query()
                ->lockForUpdate()
                ->findOrFail($invitation->id);

            abort_unless(
                $invitation->status === 'pending_approval',
                409,
                'This request is no longer pending.'
            );

            abort_unless(
                $this->isMember($project, $invitation->invited_by),
                422,
                'The requester is no longer a project member.'
            );

            abort_if(
                $project->status === 'closed',
                422,
                'This project is closed.'
            );

            abort_unless(
                $this->hasAvailableSlots($project),
                422,
                'This project has reached its capacity.'
            );

            abort_if(
                $invitation->user_id == $project->user_id ||
                $this->isMember($project, $invitation->user_id),
                422,
                'This user is already part of the project.'
            );

            $invitation->update([
                'approved_by' => $request->user()->id,
                'status' => 'pending',
            ]);
        });

        return back()->with(
            'success',
            'Invitation request approved and sent.'
        );
    }

    // Reject invitation request (owner only)
    public function reject(
        Request $request,
        ProjectInvitation $invitation
    ) {
        DB::transaction(function () use (
            $request,
            $invitation
        ) {
            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($invitation->project_id);

            abort_unless(
                $this->isOwner($project, $request->user()->id),
                403
            );

            $invitation = ProjectInvitation::query()
                ->lockForUpdate()
                ->findOrFail($invitation->id);

            abort_unless(
                $invitation->status === 'pending_approval',
                409,
                'This request is no longer pending.'
            );

            $invitation->update([
                'status' => 'rejected',
            ]);
        });

        return back()->with(
            'success',
            'Invitation request rejected.'
        );
    }

    // Accept project invitation
    public function accept(
        Request $request,
        ProjectInvitation $invitation
    ) {
        $projectId = DB::transaction(function () use (
            $request,
            $invitation
        ) {
            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($invitation->project_id);

            $invitation = ProjectInvitation::query()
                ->lockForUpdate()
                ->findOrFail($invitation->id);

            $userId = $request->user()->id;

            abort_unless(
                $invitation->user_id == $userId,
                403
            );

            abort_unless(
                $invitation->status === 'pending',
                409,
                'This invitation is no longer pending.'
            );

            abort_if(
                $project->user_id == $userId,
                422,
                'You are already the project owner.'
            );

            // Prevent duplicate membership
            if ($this->isMember($project, $userId)) {
                $invitation->update([
                    'status' => 'accepted',
                ]);

                return $project->id;
            }

            abort_if(
                $project->status === 'closed',
                422,
                'This project is closed.'
            );

            abort_unless(
                $this->hasAvailableSlots($project),
                422,
                'This project has reached its capacity.'
            );

            $project->members()->attach($userId);

            $invitation->update([
                'status' => 'accepted',
            ]);

            return $project->id;
        });

        return redirect()
            ->route('projects.show', $projectId)
            ->with(
                'success',
                'You have successfully joined the project!'
            );
    }

    // Decline project invitation
    public function decline(
        Request $request,
        ProjectInvitation $invitation
    ) {
        DB::transaction(function () use (
            $request,
            $invitation
        ) {
            Project::query()
                ->lockForUpdate()
                ->findOrFail($invitation->project_id);

            $invitation = ProjectInvitation::query()
                ->lockForUpdate()
                ->findOrFail($invitation->id);

            abort_unless(
                $invitation->user_id == $request->user()->id,
                403
            );

            abort_unless(
                $invitation->status === 'pending',
                409,
                'This invitation is no longer pending.'
            );

            $invitation->update([
                'status' => 'declined',
            ]);
        });

        return back()->with(
            'success',
            'Project invitation declined.'
        );
    }

    // Cancel invitation (owner only)
    public function cancel(
        Request $request,
        ProjectInvitation $invitation
    ) {
        DB::transaction(function () use (
            $request,
            $invitation
        ) {
            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($invitation->project_id);

            abort_unless(
                $this->isOwner($project, $request->user()->id),
                403
            );

            $invitation = ProjectInvitation::query()
                ->lockForUpdate()
                ->findOrFail($invitation->id);

            abort_unless(
                in_array($invitation->status, [
                    'pending',
                    'pending_approval',
                ], true),
                409,
                'This invitation cannot be cancelled.'
            );

            $invitation->update([
                'status' => 'cancelled',
            ]);
        });

        return back()->with(
            'success',
            'Project invitation cancelled.'
        );
    }
}