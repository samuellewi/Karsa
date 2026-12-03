<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;

// PUBLIC PAGES
Route::get('/', function () {
    return view('page.home');
})->name('home');

Route::get('/forum', function () {
    return view('page.forum');
});

Route::get('/projects', [ProjectController::class, 'index'])
    ->name('projects.index');

// GUEST ONLY
Route::middleware('guest')->group(function () {

    Route::get('/login', function () {
        return view('page.login');
    })->name('login');

    Route::get('/register', function () {
        return view('page.register');
    })->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1,register')
        ->name('register.store');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1,login')
        ->name('login.authenticate');
});

// AUTHENTICATED USERS ONLY
Route::middleware('auth')->group(function () {

    Route::get('/create-post', function () {
        return view('page.create-post');
    })->name('post.create');

    Route::get('/forum/create-forum', function () {
        return view('page.create-forum');
    })->name('forum.create-forum');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/saved', function () {
        return view('page.saved');
    })->name('saved');

    /* Page Projects */
    // Create Project
    Route::get('/projects/create', [ProjectController::class, 'create'])
        ->name('projects.create');

    // Store Project
    Route::post('/projects', [ProjectController::class, 'store'])
        ->name('projects.store');

    // Edit Project
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])
        ->whereNumber('project')
        ->name('projects.edit');

    // Update Project
    Route::put('/projects/{project}', [ProjectController::class, 'update'])
        ->whereNumber('project')
        ->name('projects.update');

    // Delete Project
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])
        ->whereNumber('project')
        ->name('projects.destroy');
});

// PROJECT DETAIL
Route::get('/projects/{project}', [ProjectController::class, 'show'])
    ->whereNumber('project')
    ->name('projects.show');

