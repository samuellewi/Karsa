<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectInvitationController;

Route::middleware('auth')->group(function () {

    // View all project invitations
    Route::get('/projects/invitations',
        [ProjectInvitationController::class, 'index'])
        ->name('projects.invitations.index');

    // Search users to invite
    Route::get('/projects/{project}/invitations/users',
        [ProjectInvitationController::class, 'searchUsers'])
        ->whereNumber('project')
        ->middleware('throttle:60,1')
        ->name('projects.invitations.users');

    // Send invitation or submit invitation request
    Route::post('/projects/{project}/invitations',
        [ProjectInvitationController::class, 'store'])
        ->whereNumber('project')
        ->middleware('throttle:20,1')
        ->name('projects.invitations.store');

    // Approve invitation request (owner only)
    Route::patch('/projects/invitations/{invitation}/approve',
        [ProjectInvitationController::class, 'approve'])
        ->whereNumber('invitation')
        ->name('projects.invitations.approve');

    // Reject invitation request (owner only)
    Route::patch('/projects/invitations/{invitation}/reject',
        [ProjectInvitationController::class, 'reject'])
        ->whereNumber('invitation')
        ->name('projects.invitations.reject');

    // Accept invitation (recipient only)
    Route::patch('/projects/invitations/{invitation}/accept',
        [ProjectInvitationController::class, 'accept'])
        ->whereNumber('invitation')
        ->name('projects.invitations.accept');

    // Decline invitation (recipient only)
    Route::patch('/projects/invitations/{invitation}/decline',
        [ProjectInvitationController::class, 'decline'])
        ->whereNumber('invitation')
        ->name('projects.invitations.decline');

    // Cancel invitation (owner only)
    Route::patch('/projects/invitations/{invitation}/cancel',
        [ProjectInvitationController::class, 'cancel'])
        ->whereNumber('invitation')
        ->name('projects.invitations.cancel');
});
