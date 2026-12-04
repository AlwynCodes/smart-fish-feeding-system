<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\Sensor;
use App\Models\SensorReading;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $farmer = $request->user();

        // Get only this farmer's ponds.
        $ponds = $farmer->ponds()
            ->with('farmer')
            ->latest()
            ->get();

        $pondIds = $ponds->pluck('id');

        // Pond overview.
        $totalPonds = $ponds->count();
        $activePonds = $ponds->where('status', 'active')->count();
        $inactivePonds = $ponds->where('status', 'inactive')->count();
        $maintenancePonds = $ponds->where('status', 'maintenance')->count();

        // Sensor overview.
        $sensors = Sensor::whereIn('pond_id', $pondIds)->get();

        $totalSensors = $sensors->count();

        $onlineSensors = $sensors->filter(function ($sensor) {
            return $sensor->status === 'active'
                && $sensor->last_reading_at
                && $sensor->last_reading_at->gte(now()->subMinutes(2));
        })->count();

        $offlineSensors = $totalSensors - $onlineSensors;

        // Alert overview.
        $alerts = Alert::whereIn('pond_id', $pondIds);

        // Both active and acknowledged alerts are unresolved.
        $openStatuses = ['active', 'acknowledged'];

        $activeAlerts = (clone $alerts)
            ->whereIn('status', $openStatuses)
            ->count();

        $acknowledgedAlerts = (clone $alerts)
            ->where('status', 'acknowledged')
            ->count();

        $warningAlerts = (clone $alerts)
            ->whereIn('status', $openStatuses)
            ->where('severity', 'warning')
            ->count();

        $criticalAlerts = (clone $alerts)
            ->whereIn('status', $openStatuses)
            ->where('severity', 'critical')
            ->count();

        // Recent alerts belonging to this farmer.
        $recentAlerts = Alert::with('pond')
            ->whereIn('pond_id', $pondIds)
            ->latest()
            ->take(5)
            ->get();

        // Latest sensor readings from this farmer's ponds.
        $latestReadings = SensorReading::with(['pond', 'sensor'])
            ->whereIn('pond_id', $pondIds)
            ->latest('measured_at')
            ->take(10)
            ->get();

        return view('farmer.dashboard', compact(
            'farmer',
            'ponds',
            'totalPonds',
            'activePonds',
            'inactivePonds',
            'maintenancePonds',
            'totalSensors',
            'onlineSensors',
            'offlineSensors',
            'activeAlerts',
            'acknowledgedAlerts',
            'warningAlerts',
            'criticalAlerts',
            'recentAlerts',
            'latestReadings'
        ));
    }
}
