<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ForumInvitationController;

Route::middleware('auth')->group(function () {

    // Search users to invite
    Route::get('/forum/{forum}/invitations/users',
        [ForumInvitationController::class, 'searchUsers'])
        ->whereNumber('forum')
        ->name('forum.invitations.users');

    // Send invitation
    Route::post('/forum/{forum}/invitations',
        [ForumInvitationController::class, 'store'])
        ->whereNumber('forum')
        ->name('forum.invitations.store');

    // Accept invitation
    Route::patch('/forum/invitations/{invitation}/accept',
        [ForumInvitationController::class, 'accept'])
        ->whereNumber('invitation')
        ->name('forum.invitations.accept');

    // Decline invitation
    Route::patch('/forum/invitations/{invitation}/decline',
        [ForumInvitationController::class, 'decline'])
        ->whereNumber('invitation')
        ->name('forum.invitations.decline');

    // Cancel invitation
    Route::patch('/forum/invitations/{invitation}/cancel',
        [ForumInvitationController::class, 'cancel'])
        ->whereNumber('invitation')
        ->name('forum.invitations.cancel');
});
