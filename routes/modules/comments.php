<?php

use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

// Retrieve comments from accessible posts
Route::get('/posts/{post}/comments', [
    CommentController::class,
    'index',
])
    ->whereNumber('post')
    ->middleware('throttle:60,1')
    ->name('comments.index');

Route::middleware('auth')->group(function () {

    Route::post('/posts/{post}/comments', [
        CommentController::class,
        'store',
    ])
        ->whereNumber('post')
        ->middleware('throttle:30,1')
        ->name('comments.store');

    Route::put('/comments/{comment}', [
        CommentController::class,
        'update',
    ])
        ->whereNumber('comment')
        ->middleware('throttle:30,1')
        ->name('comments.update');

    Route::delete('/comments/{comment}', [
        CommentController::class,
        'destroy',
    ])
        ->whereNumber('comment')
        ->middleware('throttle:30,1')
        ->name('comments.destroy');

});