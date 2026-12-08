<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Farmer\DashboardController as FarmerDashboardController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PondController;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\PondThresholdController;
use App\Http\Controllers\FeedingController;
use App\Http\Controllers\FeedingReportController;
use App\Http\Controllers\SensorReportController;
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


// Farmer Application
Route::get('/apply', [FarmerApplicationController::class, 'create'])
    ->name('applications.create');

Route::post('/apply', [FarmerApplicationController::class, 'store'])
    ->name('applications.store');

Route::get('/application/submitted', function () {
    return view('applications.submitted');
})->name('applications.submitted');

Route::get('/application/{application}/verify/{token}', [
    FarmerApplicationController::class,
    'verifyEmail',
])->middleware('signed')->name('applications.verify');

Route::get('/application/{application}/status', [
    FarmerApplicationController::class,
    'status',
])->middleware('signed')->name('applications.status');

// Approved applicants: create an account before payment.
Route::get('/application/{application}/create-account', [
    FarmerApplicationController::class,
    'createAccount',
])->middleware('signed')->name('applications.account.create');

Route::post('/application/{application}/create-account', [
    FarmerApplicationController::class,
    'storeAccount',
])->middleware(['signed', 'throttle:5,1'])->name('applications.account.store');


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

    Route::middleware('role:farmer')->group(function () {

        // Farmer Dashboard
        Route::get('/farmer/dashboard', [FarmerDashboardController::class, 'index'])
            ->name('farmer.dashboard');

        
        Route::get('/farmer/profile/edit', [FarmerProfileController::class, 'edit'])
            ->name('farmer-profile.edit');

        Route::put('/farmer/profile', [FarmerProfileController::class, 'update'])
            ->name('farmer-profile.update');

        // Farmer Follow System
        Route::post('/farmers/{farmer}/follow', [FarmerFollowController::class, 'store'])
            ->whereNumber('farmer')
            ->name('farmers.follow');

        Route::delete('/farmers/{farmer}/follow', [FarmerFollowController::class, 'destroy'])
            ->whereNumber('farmer')
            ->name('farmers.unfollow');

        // Farmer Search
        Route::get('/farmers/discover', [FarmerDiscoveryController::class, 'index'])
            ->name('farmers.discover');

        // Farmer Followers and Following
        Route::get('/farmers/followers', [FarmerConnectionsController::class, 'followers'])
            ->name('farmers.followers');

        Route::get('/farmers/following', [FarmerConnectionsController::class, 'following'])
            ->name('farmers.following');
        // Public Farmer Profiles
        Route::get('/farmers/{farmer}', [FarmerPublicProfileController::class, 'show'])
            ->whereNumber('farmer')
            ->name('farmers.show');

                // Farmer Messaging
        Route::post('/farmers/{farmer}/message', [
            FarmerMessageController::class,
            'startConversation',
        ])->whereNumber('farmer')->name('farmers.message');

        Route::get('/messages', [
            FarmerMessageController::class,
            'index',
        ])->name('messages.index');

        Route::get('/messages/{conversation}', [
            FarmerMessageController::class,
            'show',
        ])->whereNumber('conversation')->name('messages.show');

        // Floating Messenger: conversation list
        Route::get('/messages/widget', [
            FarmerMessageController::class,
            'widgetIndex',
        ])->name('messages.widget.index');

        // Floating Messenger: individual conversation
        Route::get('/messages/{conversation}/widget', [
            FarmerMessageController::class,
            'widgetShow',
        ])->whereNumber('conversation')
        ->name('messages.widget.show');

        Route::post('/messages/{conversation}/send', [
            FarmerMessageController::class,
            'store',
        ])->whereNumber('conversation')->middleware('throttle:30,1')
        ->name('messages.store');
        });

    // Notification Management
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');

    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    // Sensor Monitoring
    Route::get('/sensors', [SensorController::class, 'index'])
        ->name('sensors.index');

    Route::get('/sensors/live-data', [SensorController::class, 'liveData'])
        ->name('sensors.live-data');

    // Threshold Management
    Route::get('/thresholds', [PondThresholdController::class, 'index'])
        ->name('thresholds.index');

    Route::get('/ponds/{pond}/thresholds/{sensorType}', [PondThresholdController::class, 'edit'])
        ->name('thresholds.edit');

    Route::put('/ponds/{pond}/thresholds', [PondThresholdController::class, 'update'])
        ->name('thresholds.update');

    // Alert Management
    Route::delete('/alerts/resolved', [AlertController::class, 'clearResolved'])
        ->name('alerts.clear-resolved');

    Route::get('/alerts', [AlertController::class, 'index'])
        ->name('alerts.index');

    Route::get('/alerts/{alert}', [AlertController::class, 'show'])
        ->name('alerts.show');

    Route::post('/alerts/{alert}/acknowledge', [AlertController::class, 'acknowledge'])
        ->name('alerts.acknowledge');

    Route::post('/alerts/{alert}/resolve', [AlertController::class, 'resolve'])
        ->name('alerts.resolve');

    // Feeding Management
    Route::get('/feeding', [FeedingController::class, 'index'])
        ->name('feeding.index');

    Route::get('/feeding/schedules/create', [FeedingController::class, 'createSchedule'])
        ->name('feeding.schedules.create');

    Route::post('/feeding/schedules', [FeedingController::class, 'storeSchedule'])
        ->name('feeding.schedules.store');

    Route::get('/feeding/schedules/{schedule}/edit', [FeedingController::class, 'editSchedule'])
        ->name('feeding.schedules.edit');

    Route::put('/feeding/schedules/{schedule}', [FeedingController::class, 'updateSchedule'])
        ->name('feeding.schedules.update');

    Route::delete('/feeding/schedules/{schedule}', [FeedingController::class, 'destroySchedule'])
        ->name('feeding.schedules.destroy');

    Route::get('/feeding/records/create', [FeedingController::class, 'createRecord'])
        ->name('feeding.records.create');

    Route::post('/feeding/records', [FeedingController::class, 'storeRecord'])
        ->name('feeding.records.store');

    Route::get('/feeding/reports', [FeedingReportController::class, 'index'])
        ->name('feeding.reports.index');

    // Sensor Reports & Analytics
    Route::get('/sensors/reports', [SensorReportController::class, 'index'])
        ->name('sensors.reports.index');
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

    // Farmer Application Management
    Route::get('/admin/applications', [AdminFarmerApplicationController::class, 'index'])
        ->name('admin.applications.index');

    Route::get('/admin/applications/{application}', [AdminFarmerApplicationController::class, 'show'])
        ->name('admin.applications.show');

    Route::post('/admin/applications/{application}/approve', [AdminFarmerApplicationController::class, 'approve'])
        ->name('admin.applications.approve');

    Route::post('/admin/applications/{application}/reject', [AdminFarmerApplicationController::class, 'reject'])
        ->name('admin.applications.reject');

    // Audit Logs
    Route::get('/admin/audit-logs', [AuditLogController::class, 'index'])
        ->name('admin.audit-logs.index');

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
