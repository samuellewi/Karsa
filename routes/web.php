<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectMessageController;
use App\Http\Controllers\ProjectTaskController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileImageController;
use App\Http\Controllers\PeopleController;

// PUBLIC PAGES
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

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/saved', [
        \App\Http\Controllers\SavedPostController::class,
        'index',
    ])->name('saved');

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

    // Join Project
    Route::post('/projects/{project}/join', [ProjectController::class, 'join'])
        ->whereNumber('project')
        ->name('projects.join');

    // Leave Project
    Route::delete('/projects/{project}/leave', [ProjectController::class, 'leave'])
        ->whereNumber('project')
        ->name('projects.leave');

    // Remove Project Member (Owner Only)
    Route::delete('/projects/{project}/members/{member}', [ProjectController::class, 'removeMember'])
        ->whereNumber(['project', 'member'])
        ->name('projects.members.remove');

    // Project Group Chat
    Route::middleware('auth')->group(function () {

    // Get Project Messages
    Route::get('/projects/{project}/messages',
        [ProjectMessageController::class, 'index'])
        ->whereNumber('project')
        ->name('projects.messages.index');

    // Send Project Message
    Route::post('/projects/{project}/messages',
        [ProjectMessageController::class, 'store'])
        ->whereNumber('project')
        ->middleware('throttle:30,1')
        ->name('projects.messages.store');

    // Project Task Management
    Route::middleware('auth')->group(function () {

        // Get Project Tasks
        Route::get('/projects/{project}/tasks',
            [ProjectTaskController::class, 'index'])
            ->whereNumber('project')
            ->name('projects.tasks.index');

        // Create Task
        Route::post('/projects/{project}/tasks',
            [ProjectTaskController::class, 'store'])
            ->whereNumber('project')
            ->name('projects.tasks.store');

        // Update Task
        Route::put('/projects/{project}/tasks/{task}',
            [ProjectTaskController::class, 'update'])
            ->whereNumber(['project', 'task'])
            ->name('projects.tasks.update');

        // Update Task Status
        Route::patch('/projects/{project}/tasks/{task}/status',
            [ProjectTaskController::class, 'updateStatus'])
            ->whereNumber(['project', 'task'])
            ->name('projects.tasks.status');

        // Delete Task
        Route::delete('/projects/{project}/tasks/{task}',
            [ProjectTaskController::class, 'destroy'])
            ->whereNumber(['project', 'task'])
            ->name('projects.tasks.destroy');

        });
    });
});

// PROJECT DETAIL
Route::get('/projects/{project}', [ProjectController::class, 'show'])
    ->middleware('auth')
    ->whereNumber('project')
    ->name('projects.show');

// MODULAR ROUTING
foreach (glob(__DIR__.'/modules/*.php') as $routeFile) {
    require $routeFile;
}

// PROFILE & PEOPLE PAGE
Route::middleware('auth')->group(function () {
    // Own Profile
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile');

    Route::get('/people', [PeopleController::class, 'index'])
        ->name('people');

    // SEND TEAM UP REQUEST
    Route::post('/people/{id}/team-up', [PeopleController::class, 'sendRequest'])
        ->whereNumber('id')
        ->name('people.team-up');
        
    // Update Profile
    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::post('/profile/image', [ProfileImageController::class, 'update'])
    ->name('profile.image.update');

    // CONNECTION REQUESTS
    Route::get('/people/requests', [PeopleController::class, 'incomingRequests'])
    ->name('people.requests');

    Route::post('/people/requests/{id}/accept', [PeopleController::class, 'acceptRequest'])
        ->whereNumber('id')
        ->name('people.requests.accept');

    Route::post('/people/requests/{id}/reject', [PeopleController::class, 'rejectRequest'])
        ->whereNumber('id')
        ->name('people.requests.reject');
});

// Other User Profile
Route::get('/profile/{id}', [ProfileController::class, 'show'])
    ->whereNumber('id')
    ->name('profile.show');
