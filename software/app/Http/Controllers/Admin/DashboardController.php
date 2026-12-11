<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Feeder;
use App\Models\FeederStatus;
use App\Models\MobileFeedEvent;
use App\Models\Pond;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::count();
        $totalFarmers = User::where('role', 'user')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $activeUsers = User::where('is_active', true)->count();

        $totalPonds = Pond::count();
        $activePonds = Pond::where('status', 'active')->count();
        $inactivePonds = Pond::where('status', 'inactive')->count();
        $maintenancePonds = Pond::where('status', 'maintenance')->count();

        $feeders = Feeder::with('users')->latest()->get();
        $statuses = FeederStatus::all()->keyBy('device_id');

        $activeFeederPonds = $feeders->map(function (Feeder $feeder) use ($statuses) {
            $status = $statuses->get($feeder->device_id);
            $online = $status
                && $status->online
                && $status->last_seen_at?->greaterThan(now()->subSeconds(60));
            $lastFeed = MobileFeedEvent::where('device_id', $feeder->device_id)
                ->latest()
                ->first();
            $owner = $feeder->users->first();

            return (object) [
                'id' => $feeder->id,
                'device_id' => $feeder->device_id,
                'pond_name' => $owner?->pivot?->nickname ?: $feeder->name,
                'owner_name' => $owner?->name ?? 'Unassigned',
                'mac' => $status?->payload['mac'] ?? null,
                'wifi_ssid' => $status?->payload['wifi_ssid'] ?? null,
                'ip' => $status?->payload['ip'] ?? null,
                'online' => (bool) $online,
                'sleeping' => (bool) ($status?->payload['sleeping'] ?? $feeder->is_sleeping),
                'feeding' => (bool) ($status?->payload['feeding'] ?? false),
                'last_seen_at' => $status?->last_seen_at,
                'last_feed' => $lastFeed,
            ];
        });

        $onlineFeedersCount = $activeFeederPonds->where('online', true)->count();
        $recentFeedEvents = MobileFeedEvent::with('user')
            ->latest()
            ->take(8)
            ->get();

        $recentActivities = AuditLog::with('user')
            ->latest()
            ->take(8)
            ->get();

        $ponds = Pond::with('farmer')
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
            'activeFeederPonds',
            'onlineFeedersCount',
            'recentFeedEvents',
            'recentActivities',
            'ponds'
        ));
    }
}
