<?php

namespace App\Providers;

use App\Models\ForumInvitation;
use App\Models\ProjectInvitation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('components.notification-dropdown', function ($view) {

            $pendingInvitations = collect();
            $pendingInvitationCount = 0;

            if (Auth::check()) {
                $query = ForumInvitation::query()
                    ->where('user_id', Auth::id())
                    ->where('status', 'pending');

                $pendingInvitationCount = (clone $query)->count();

                $pendingInvitations = $query
                    ->with([
                        'forum:id,name,icon,visibility',
                        'inviter:id,name',
                    ])
                    ->latest('updated_at')
                    ->orderByDesc('id')
                    ->limit(5)
                    ->get();
            }

            $view->with([
                'notificationInvitations' => $pendingInvitations,
                'notificationInvitationCount' => $pendingInvitationCount,
            ]);
        });

        // Project invitation notifications
        View::composer('components.notification-dropdown', function ($view) {

            $projectInvitations = collect();
            $projectInvitationCount = 0;

            $projectApprovalRequests = collect();
            $projectApprovalCount = 0;

            if (Auth::check()) {

                $userId = Auth::id();

                // Invitations received by the current user
                $invitationQuery = ProjectInvitation::query()
                    ->where('user_id', $userId)
                    ->where('status', 'pending');

                $projectInvitationCount = (clone $invitationQuery)
                    ->count();

                $projectInvitations = $invitationQuery
                    ->with([
                        'project:id,title',
                        'inviter:id,name,avatar',
                        'approver:id,name,avatar',
                    ])
                    ->latest('updated_at')
                    ->orderByDesc('id')
                    ->limit(5)
                    ->get();

                // Invitation requests requiring owner approval
                $approvalQuery = ProjectInvitation::query()
                    ->where('status', 'pending_approval')
                    ->whereHas('project', function ($query) use ($userId) {
                        $query->where('user_id', $userId);
                    });

                $projectApprovalCount = (clone $approvalQuery)
                    ->count();

                $projectApprovalRequests = $approvalQuery
                    ->with([
                        'project:id,title',
                        'inviter:id,name,avatar',
                        'recipient:id,name,avatar',
                    ])
                    ->latest('updated_at')
                    ->orderByDesc('id')
                    ->limit(5)
                    ->get();
            }

            $view->with([
                'notificationProjectInvitations' => $projectInvitations,
                'notificationProjectInvitationCount' => $projectInvitationCount,
                'notificationProjectApprovals' => $projectApprovalRequests,
                'notificationProjectApprovalCount' => $projectApprovalCount,
            ]);
        });

    }
}
