<?php

use App\Http\Controllers\MobileFeedController;
use App\Http\Controllers\MobileFeederController;
use App\Http\Controllers\MobileScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'mobile.dashboard')->name('dashboard');

    Route::get('/mobile/feeders', [MobileFeederController::class, 'index'])->name('mobile.feeders.index');
    Route::post('/mobile/feeders/pair', [MobileFeederController::class, 'pair'])->name('mobile.feeders.pair');
    Route::post('/mobile/feeders/select', [MobileFeederController::class, 'select'])->name('mobile.feeders.select');
    Route::patch('/mobile/feeders/{feeder}', [MobileFeederController::class, 'updateSettings'])->name('mobile.feeders.update');
    Route::delete('/mobile/feeders/{feeder}/unpair', [MobileFeederController::class, 'unpair'])->name('mobile.feeders.unpair');
    Route::post('/mobile/feeders/{feeder}/passcode', [MobileFeederController::class, 'updatePasscode'])->name('mobile.feeders.passcode');
    Route::post('/mobile/feeders/{feeder}/calibrate-test', [MobileFeederController::class, 'calibrateTest'])->name('mobile.feeders.calibrate.test');
    Route::post('/mobile/feeders/{feeder}/calibrate', [MobileFeederController::class, 'calibrateSave'])->name('mobile.feeders.calibrate.save');
    Route::post('/mobile/feeders/{feeder}/sleep', [MobileFeederController::class, 'updateSleep'])->name('mobile.feeders.sleep');
    Route::post('/mobile/feeders/{feeder}/identify', [MobileFeederController::class, 'identify'])->name('mobile.feeders.identify');
    Route::patch('/mobile/account', [MobileFeederController::class, 'updateAccount'])->name('mobile.account.update');

    Route::post('/mobile/feed-events', [MobileFeedController::class, 'store'])->name('mobile.feed.store');
    Route::get('/mobile/feed-events', [MobileFeedController::class, 'index'])->name('mobile.feed.index');
    Route::get('/mobile/device-status', [MobileFeedController::class, 'status'])->name('mobile.device.status');
    Route::get('/mobile/feed-notifications', [MobileFeedController::class, 'notifications'])->name('mobile.feed.notifications');
    Route::get('/mobile/schedules', [MobileScheduleController::class, 'index'])->name('mobile.schedules.index');
    Route::post('/mobile/schedules', [MobileScheduleController::class, 'store'])->name('mobile.schedules.store');
    Route::patch('/mobile/schedules/{schedule}', [MobileScheduleController::class, 'update'])->name('mobile.schedules.update');
    Route::delete('/mobile/schedules/{schedule}', [MobileScheduleController::class, 'destroy'])->name('mobile.schedules.destroy');
});

require __DIR__ . '/auth.php';
