
<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Farmer\DashboardController as FarmerDashboardController;
use App\Http\Controllers\MobileAuthController;
use App\Http\Controllers\MobileFeedController;
use App\Http\Controllers\MobileFeederController;
use App\Http\Controllers\MobileScheduleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PondController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\SystemSettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\FarmerApplicationController;
use App\Http\Controllers\Admin\FarmerApplicationController as AdminFarmerApplicationController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\FarmerProfileController;
use App\Http\Controllers\FarmerFollowController;
use App\Http\Controllers\FarmerDiscoveryController;
use App\Http\Controllers\FarmerConnectionsController;
use App\Http\Controllers\FarmerPublicProfileController;
use App\Http\Controllers\FarmerMessageController;
use Illuminate\Support\Facades\Route;


// Public Pages
Route::get('/', [PublicPageController::class, 'home'])
    ->name('home');

Route::get('/how-it-works', [PublicPageController::class, 'howItWorks'])
    ->name('pages.how-it-works');

Route::get('/hardware-package', [PublicPageController::class, 'hardwarePackage'])
    ->name('pages.hardware-package');

Route::get('/pricing', [PublicPageController::class, 'pricing'])
    ->name('pages.pricing');


// Public Mobile App Entry & Auth (stays inside /app)
Route::view('/app', 'mobile.dashboard')->name('mobile.dashboard');
Route::post('/app/login', [MobileAuthController::class, 'login'])->middleware('guest')->name('mobile.login');
Route::post('/app/register', [MobileAuthController::class, 'register'])->middleware('guest')->name('mobile.register');
Route::post('/app/logout', [MobileAuthController::class, 'logout'])->middleware('auth')->name('mobile.logout');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('farmer.dashboard');
    })->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');
    });

    Route::middleware('role:user')->group(function () {

        // User Dashboard
        Route::get('/farmer/dashboard', [FarmerDashboardController::class, 'index'])
            ->name('farmer.dashboard');

        // Farmer Profile Management
        Route::get('/farmer/profile/edit', [FarmerProfileController::class, 'edit'])
            ->name('farmer-profile.edit');

        Route::put('/farmer/profile', [FarmerProfileController::class, 'update'])
            ->name('farmer-profile.update');

        // Farmer Directory
        Route::get('/farmers/discover', [FarmerDiscoveryController::class, 'index'])
            ->name('farmers.discover');

        // Public Farmer Profiles
        Route::get('/farmers/{farmer}', [FarmerPublicProfileController::class, 'show'])
            ->whereNumber('farmer')
            ->name('farmers.show');

        // Farmer Follow & Connections
        Route::post('/farmers/{farmer}/follow', [FarmerFollowController::class, 'store'])
            ->whereNumber('farmer')
            ->name('farmers.follow');
        Route::delete('/farmers/{farmer}/follow', [FarmerFollowController::class, 'destroy'])
            ->whereNumber('farmer')
            ->name('farmers.unfollow');
        Route::get('/farmers/followers', [FarmerConnectionsController::class, 'followers'])
            ->name('farmers.followers');
        Route::get('/farmers/following', [FarmerConnectionsController::class, 'following'])
            ->name('farmers.following');

        // Farmer Messaging
        Route::post('/farmers/{farmer}/message', [FarmerMessageController::class, 'startConversation'])
            ->whereNumber('farmer')
            ->name('farmers.message');
        Route::get('/messages', [FarmerMessageController::class, 'index'])
            ->name('messages.index');
        Route::get('/messages/{conversation}', [FarmerMessageController::class, 'show'])
            ->whereNumber('conversation')
            ->name('messages.show');
        Route::get('/messages/widget', [FarmerMessageController::class, 'widgetIndex'])
            ->name('messages.widget.index');
        Route::get('/messages/{conversation}/widget', [FarmerMessageController::class, 'widgetShow'])
            ->whereNumber('conversation')
            ->name('messages.widget.show');
        Route::post('/messages/{conversation}/send', [FarmerMessageController::class, 'store'])
            ->whereNumber('conversation')
            ->middleware('throttle:30,1')
            ->name('messages.store');
    });

    // Notification Management
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');

    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    // Mobile Feeder API Routes (unified with Website)
    Route::get('/mobile/feeders', [MobileFeederController::class, 'index'])->name('mobile.feeders.index');
    Route::get('/mobile/feeders/discover', [MobileFeederController::class, 'discover'])->name('mobile.feeders.discover');
    Route::post('/mobile/feeders/pair', [MobileFeederController::class, 'pair'])->name('mobile.feeders.pair');
    Route::post('/mobile/feeders/select', [MobileFeederController::class, 'select'])->name('mobile.feeders.select');
    Route::patch('/mobile/feeders/{feeder}', [MobileFeederController::class, 'updateSettings'])->name('mobile.feeders.update');
    Route::delete('/mobile/feeders/{feeder}/unpair', [MobileFeederController::class, 'unpair'])->name('mobile.feeders.unpair');
    Route::post('/mobile/feeders/{feeder}/passcode', [MobileFeederController::class, 'updatePasscode'])->name('mobile.feeders.passcode');
    Route::post('/mobile/feeders/{feeder}/wifi/scan', [MobileFeederController::class, 'scanWifi'])->name('mobile.feeders.wifi.scan');
    Route::get('/mobile/feeders/{feeder}/wifi/networks', [MobileFeederController::class, 'wifiNetworks'])->name('mobile.feeders.wifi.networks');
    Route::post('/mobile/feeders/{feeder}/wifi', [MobileFeederController::class, 'updateWifi'])->name('mobile.feeders.wifi.update');
    Route::post('/mobile/feeders/{feeder}/calibrate-test', [MobileFeederController::class, 'calibrateTest'])->name('mobile.feeders.calibrate.test');
    Route::post('/mobile/feeders/{feeder}/calibrate', [MobileFeederController::class, 'calibrateSave'])->name('mobile.feeders.calibrate.save');
    Route::post('/mobile/feeders/{feeder}/sleep', [MobileFeederController::class, 'updateSleep'])->name('mobile.feeders.sleep');
    Route::post('/mobile/feeders/{feeder}/identify', [MobileFeederController::class, 'identify'])->name('mobile.feeders.identify');
    Route::patch('/mobile/account', [MobileFeederController::class, 'updateAccount'])->name('mobile.account.update');

    Route::post('/mobile/feed-events', [MobileFeedController::class, 'store'])->name('mobile.feed.store');
    Route::get('/mobile/feed-events', [MobileFeedController::class, 'index'])->name('mobile.feed.index');
    Route::get('/mobile/device-status', [MobileFeedController::class, 'status'])->name('mobile.device.status');
    Route::get('/mobile/feed-notifications', [MobileFeedController::class, 'notifications'])->name('mobile.feed.notifications');
    Route::post('/mobile/feed-notifications/read-all', [MobileFeedController::class, 'markNotificationsRead'])->name('mobile.feed.notifications.read-all');
    Route::get('/mobile/schedules', [MobileScheduleController::class, 'index'])->name('mobile.schedules.index');
    Route::post('/mobile/schedules', [MobileScheduleController::class, 'store'])->name('mobile.schedules.store');
    Route::patch('/mobile/schedules/{schedule}', [MobileScheduleController::class, 'update'])->name('mobile.schedules.update');
    Route::delete('/mobile/schedules/{schedule}', [MobileScheduleController::class, 'destroy'])->name('mobile.schedules.destroy');
});


// Profile Management (Private Account Settings)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


// Pond Management
Route::middleware('auth')->group(function () {
    Route::get('/ponds', [PondController::class, 'index'])
        ->name('ponds.index');

    Route::get('/ponds/create', [PondController::class, 'create'])
        ->name('ponds.create');

    Route::post('/ponds', [PondController::class, 'store'])
        ->name('ponds.store');

    Route::get('/ponds/{pond}', [PondController::class, 'show'])
        ->name('ponds.show');

    Route::get('/ponds/{pond}/edit', [PondController::class, 'edit'])
        ->name('ponds.edit');

    Route::put('/ponds/{pond}', [PondController::class, 'update'])
        ->name('ponds.update');

    Route::patch('/ponds/{pond}/deactivate', [PondController::class, 'deactivate'])
        ->name('ponds.deactivate');
});


// Administrator Management
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {

    // System Settings
    Route::get('/admin/settings', [SystemSettingController::class, 'index'])
        ->name('admin.settings.index');

    Route::put('/admin/settings', [SystemSettingController::class, 'update'])
        ->name('admin.settings.update');

    // User Management
    Route::get('/admin/users', [UserController::class, 'index'])
        ->name('admin.users.index');

    Route::get('/admin/users/create', [UserController::class, 'create'])
        ->name('admin.users.create');

    Route::post('/admin/users', [UserController::class, 'store'])
        ->name('admin.users.store');

    Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])
        ->name('admin.users.edit');

    Route::put('/admin/users/{user}', [UserController::class, 'update'])
        ->name('admin.users.update');

    Route::patch('/admin/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
        ->name('admin.users.toggle-status');

    Route::delete('/ponds/{pond}', [PondController::class, 'destroy'])
        ->name('ponds.destroy');
});


require __DIR__.'/auth.php';
