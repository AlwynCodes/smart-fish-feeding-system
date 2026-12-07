<?php

use App\Http\Controllers\MobileFeedController;
use App\Http\Controllers\MobileScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'mobile.dashboard')->name('dashboard');
    Route::post('/mobile/feed-events', [MobileFeedController::class, 'store'])->name('mobile.feed.store');
    Route::get('/mobile/feed-events', [MobileFeedController::class, 'index'])->name('mobile.feed.index');
    Route::get('/mobile/device-status', [MobileFeedController::class, 'status'])->name('mobile.device.status');
    Route::get('/mobile/feed-notifications', [MobileFeedController::class, 'notifications'])->name('mobile.feed.notifications');
    Route::get('/mobile/schedules', [MobileScheduleController::class, 'index'])->name('mobile.schedules.index');
    Route::post('/mobile/schedules', [MobileScheduleController::class, 'store'])->name('mobile.schedules.store');
    Route::patch('/mobile/schedules/{schedule}', [MobileScheduleController::class, 'update'])->name('mobile.schedules.update');
    Route::delete('/mobile/schedules/{schedule}', [MobileScheduleController::class, 'destroy'])->name('mobile.schedules.destroy');
});

require __DIR__.'/auth.php';
