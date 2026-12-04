<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ForumController;

// Public forum page
Route::get('/forum', [ForumController::class, 'index'])
    ->name('forum.index');

// Authenticated users only
Route::middleware('auth')->group(function () {

    Route::get('/forum/create-forum', [ForumController::class, 'create'])
        ->name('forum.create-forum');

    Route::post('/forum', [ForumController::class, 'store'])
        ->name('forum.store');

    Route::post('/forum/{forum}/join', [ForumController::class, 'join'])
        ->whereNumber('forum')
        ->name('forum.join');

    Route::delete('/forum/{forum}/leave', [ForumController::class, 'leave'])
        ->whereNumber('forum')
        ->name('forum.leave');

});