<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ForumPostController;

Route::middleware('auth')->group(function () {

    // Create forum post
    Route::get('/forum/{forum}/posts/create',
        [ForumPostController::class, 'create'])
        ->whereNumber('forum')
        ->name('forum.posts.create');

    // Store forum post
    Route::post('/forum/{forum}/posts',
        [ForumPostController::class, 'store'])
        ->whereNumber('forum')
        ->name('forum.posts.store');

});