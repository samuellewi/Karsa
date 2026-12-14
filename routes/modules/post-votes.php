<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostVoteController;

Route::post('/posts/{post}/vote', [
    PostVoteController::class,
    'store',
])
    ->middleware(['auth', 'throttle:60,1'])
    ->whereNumber('post')
    ->name('post.vote');