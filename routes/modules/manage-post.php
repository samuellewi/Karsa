<?php

use App\Http\Controllers\PostManagementController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    Route::get('/posts/{post}/edit', [
        PostManagementController::class,
        'edit',
    ])
        ->whereNumber('post')
        ->name('post.edit');

    Route::put('/posts/{post}', [
        PostManagementController::class,
        'update',
    ])
        ->whereNumber('post')
        ->name('post.update');

    Route::delete('/posts/{post}', [
        PostManagementController::class,
        'destroy',
    ])
        ->whereNumber('post')
        ->name('post.destroy');

});