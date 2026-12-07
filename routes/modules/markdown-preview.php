<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MarkdownPreviewController;

Route::post('/markdown/preview', [
    MarkdownPreviewController::class,
    'preview',
])
    ->middleware(['auth', 'throttle:30,1'])
    ->name('markdown.preview');