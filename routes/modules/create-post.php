<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::middleware('auth')->group(function () {

    Route::get('/create-post', [PostController::class, 'create'])
        ->name('post.create');

    Route::post('/create-post', [PostController::class, 'store'])
        ->name('post.store');

});