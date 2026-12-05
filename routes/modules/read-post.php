<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostReadController;

// General post feed
Route::get('/', [PostReadController::class, 'index'])
    ->name('home');