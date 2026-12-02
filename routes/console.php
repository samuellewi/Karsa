<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

if (config('services.supabase.cleanup_scheduler_enabled') === true) {
    Schedule::command('posts:cleanup-images --delete')
        ->hourly()
        ->withoutOverlapping(60)
        ->environments(['local', 'production'])
        ->appendOutputTo(
            storage_path('logs/post-image-cleanup.log')
        );
}