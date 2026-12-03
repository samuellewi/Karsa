<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// PUBLIC PAGES
Route::get('/', function () {
    return view('page.home');
})->name('home');

Route::get('/forum', function () {
    return view('page.forum');
});

Route::get('/projects', function () {
    return view('page.projects');
})->name('projects.index');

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

    Route::get('/forum/create-forum', function () {
        return view('page.create-forum');
    })->name('forum.create-forum');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/saved', function () {
        return view('page.saved');
    })->name('saved');

    Route::get('/projects/create', function () {
        return view('page.create-project');
    })->name('projects.create');
});

// people page
Route::view('/people', 'page.people')->name('people');

// MODULAR ROUTING
foreach (glob(__DIR__.'/modules/*.php') as $routeFile) {
    require $routeFile;
}
