<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Feeder;
use App\Models\FeederStatus;
use App\Models\MobileFeedEvent;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $ponds = $user->ponds()
            ->with('farmer')
            ->latest()
            ->get();

        $totalPonds = $ponds->count();
        $activePonds = $ponds->where('status', 'active')->count();
        $inactivePonds = $ponds->where('status', 'inactive')->count();
        $maintenancePonds = $ponds->where('status', 'maintenance')->count();

        $feeders = $user->feeders()->orderBy('feeder_user.id')->get();
        $statuses = FeederStatus::whereIn('device_id', $feeders->pluck('device_id'))
            ->get()
            ->keyBy('device_id');

        $activeFeederPonds = $feeders->map(function (Feeder $feeder) use ($statuses) {
            $status = $statuses->get($feeder->device_id);
            $online = $status
                && $status->online
                && $status->last_seen_at?->greaterThan(now()->subSeconds(60));
            $lastFeed = MobileFeedEvent::where('device_id', $feeder->device_id)
                ->latest()
                ->first();

            return (object) [
                'id' => $feeder->id,
                'device_id' => $feeder->device_id,
                'pond_name' => $feeder->pivot?->nickname ?: $feeder->name,
                'online' => (bool) $online,
                'sleeping' => (bool) ($status?->payload['sleeping'] ?? $feeder->is_sleeping),
                'feeding' => (bool) ($status?->payload['feeding'] ?? false),
                'last_seen_at' => $status?->last_seen_at,
                'last_feed' => $lastFeed,
            ];
        });

        $recentFeedEvents = MobileFeedEvent::where('user_id', $user->id)
            ->latest()
            ->take(8)
            ->get();

        return view('farmer.dashboard', [
            'farmer' => $user,
            'ponds' => $ponds,
            'totalPonds' => $totalPonds,
            'activePonds' => $activePonds,
            'inactivePonds' => $inactivePonds,
            'maintenancePonds' => $maintenancePonds,
            'activeFeederPonds' => $activeFeederPonds,
            'recentFeedEvents' => $recentFeedEvents,
        ]);
    }
}
