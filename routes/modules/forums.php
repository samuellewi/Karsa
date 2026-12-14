<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ForumController;

// Public forum page
Route::get('/forum', [ForumController::class, 'index'])
    ->name('forum.index');

// Forum detail
Route::get('/forum/{forum}', [ForumController::class, 'show'])
    ->whereNumber('forum')
    ->name('forum.show');

// Authenticated users only
Route::middleware('auth')->group(function () {

    // Create forum
    Route::get('/forum/create-forum', [ForumController::class, 'create'])
        ->name('forum.create-forum');

    Route::post('/forum', [ForumController::class, 'store'])
        ->name('forum.store');

    // Join forum
    Route::post('/forum/{forum}/join', [ForumController::class, 'join'])
        ->whereNumber('forum')
        ->name('forum.join');

    // Leave forum
    Route::delete('/forum/{forum}/leave', [ForumController::class, 'leave'])
        ->whereNumber('forum')
        ->name('forum.leave');

    // Edit forum
    Route::get('/forum/{forum}/edit', [ForumController::class, 'edit'])
        ->whereNumber('forum')
        ->name('forum.edit');

    // Update forum
    Route::put('/forum/{forum}', [ForumController::class, 'update'])
        ->whereNumber('forum')
        ->name('forum.update');

    // Delete forum
    Route::delete('/forum/{forum}', [ForumController::class, 'destroy'])
        ->whereNumber('forum')
        ->name('forum.destroy');

    // Update forum member role
    Route::patch('/forum/{forum}/members/{member}/role',
        [ForumController::class, 'updateMemberRole'])
        ->whereNumber('forum')
        ->whereNumber('member')
        ->name('forum.members.role');

    // Remove forum member
    Route::delete('/forum/{forum}/members/{member}',
        [ForumController::class, 'removeMember'])
        ->whereNumber('forum')
        ->whereNumber('member')
        ->name('forum.members.remove');

});