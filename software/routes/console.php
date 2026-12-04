<?php

use App\Models\SystemSetting;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Sensor simulation scheduler.
Schedule::command('sensors:simulate')
    ->everyMinute()
    ->when(function (): bool {
        $simulationInterval = (int) SystemSetting::getValue(
            'simulation_interval',
            '1'
        );

        $simulationInterval = max(1, min(60, $simulationInterval));

        return now()->minute % $simulationInterval === 0;
    });

// Automatic feeding schedule detection.
Schedule::command('feedsense:process-feeding-schedules')
    ->everyMinute()
    ->withoutOverlapping();

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
