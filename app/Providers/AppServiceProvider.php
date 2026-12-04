<?php

namespace App\Providers;

use App\Models\ForumInvitation;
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

            if (auth()->check()) {
                $query = ForumInvitation::query()
                    ->where('user_id', auth()->id())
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
    }
}
