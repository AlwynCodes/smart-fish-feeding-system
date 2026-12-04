<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pond;
use App\Models\Sensor;
use App\Models\Alert;
use App\Models\SensorReading;
use App\Models\AuditLog;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::count();
        $totalFarmers = User::where('role', 'farmer')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $activeUsers = User::where('is_active', true)->count();

        $totalPonds = Pond::count();
        $activePonds = Pond::where('status', 'active')->count();
        $inactivePonds = Pond::where('status', 'inactive')->count();
        $maintenancePonds = Pond::where('status', 'maintenance')->count();

        $totalSensors = Sensor::count();

        $activeSensors = Sensor::where('status', 'active')->count();

        $onlineSensors = Sensor::where('status', 'active')
            ->where('last_reading_at', '>=', now()->subMinutes(2))
            ->count();

        $offlineSensors = $activeSensors - $onlineSensors;

        $activeAlerts = Alert::whereIn('status', [
            'active',
            'acknowledged',
        ])->count();

        $warningAlerts = Alert::whereIn('status', [
            'active',
            'acknowledged',
        ])->where('severity', 'warning')->count();

        $criticalAlerts = Alert::whereIn('status', [
            'active',
            'acknowledged',
        ])->where('severity', 'critical')->count();

        $recentAlerts = Alert::with(['pond', 'sensor'])
            ->latest()
            ->take(5)
            ->get();

        $recentReadings = SensorReading::with(['pond', 'sensor'])
            ->latest('measured_at')
            ->take(10)
            ->get();

        $recentActivities = AuditLog::with('user')
            ->latest()
            ->take(8)
            ->get();

        $ponds = Pond::with([
            'farmer',
            'sensors.latestReading',
        ])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalFarmers',
            'totalAdmins',
            'activeUsers',
            'totalPonds',
            'activePonds',
            'inactivePonds',
            'maintenancePonds',
            'totalSensors',
            'activeSensors',
            'onlineSensors',
            'offlineSensors',
            'activeAlerts',
            'warningAlerts',
            'criticalAlerts',
            'recentAlerts',
            'recentReadings',
            'recentActivities',
            'ponds'
        ));
    }
}
