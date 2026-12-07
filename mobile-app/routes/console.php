
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Generate simulated sensor readings every 10 seconds.
Schedule::command('sensors:simulate')
    ->everyTenSeconds()
    ->withoutOverlapping();

// Automatic feeding schedule detection.
Schedule::command('feedsense:process-feeding-schedules')
    ->everyMinute()
    ->withoutOverlapping();

Schedule::command('feedsense:run-mobile-feed-schedules')
    ->everyMinute()
    ->withoutOverlapping();

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
