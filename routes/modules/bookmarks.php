<?php

use App\Http\Controllers\BookmarkController;
use Illuminate\Support\Facades\Route;

Route::post('/posts/{post}/bookmark', [
    BookmarkController::class,
    'store',
])
    ->middleware(['auth', 'throttle:60,1'])
    ->whereNumber('post')
    ->name('post.bookmark');