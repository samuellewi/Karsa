<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostImageController;

Route::get('/post-images/{image}',
    [PostImageController::class, 'show'])
    ->whereNumber('image')
    ->name('post-images.show');