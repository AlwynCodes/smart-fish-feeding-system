<?php

namespace App\Http\Controllers;

use App\Models\Pond;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PondThresholdController extends Controller
{
    /**
     * Display automatically assigned thresholds and current sensor readings.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $pondsQuery = Pond::with([
            'farmer',
            'thresholds',
            'sensors.latestReading',
        ]);

        if ($user->isFarmer()) {
            $pondsQuery->where('farmer_id', $user->id);
        } elseif (!$user->isAdmin()) {
            abort(403);
        }

        $ponds = $pondsQuery->latest()->get();

        return view('thresholds.index', compact('ponds'));
    }

    /**
     * Prevent manual threshold configuration.
     */
    public function edit(Request $request, Pond $pond, string $sensorType): View
    {
        abort(403, 'Thresholds are automatically assigned by FeedSense.');
    }

    /**
     * Prevent manual threshold updates.
     */
    public function update(Request $request, Pond $pond)
    {
        abort(403, 'Thresholds are automatically managed by FeedSense.');
    }
}
