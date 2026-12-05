<?php

use App\Http\Controllers\PostManagementController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    Route::delete('/posts/{post}', [
        PostManagementController::class,
        'destroy',
    ])
        ->whereNumber('post')
        ->name('post.destroy');

});