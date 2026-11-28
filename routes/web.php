<?php

use Illuminate\Support\Facades\Route;

// PAGE
Route::get('/', function () {
    return view('page.home');
});

Route::get('/create-post', function () {
    return view('page.create-post');
})->name('post.create');

Route::get('/forum', function () {
    return view('page.forum');
});

Route::get('/forum/create-forum', function () {
    return view('page.create-forum');
})->name('forum.create-forum');


// AUTH(login register)
Route::get('/login', function () {
    return view('page.login');
})->name('login');

Route::get('/register', function () {
    return view('page.register');
})->name('register');