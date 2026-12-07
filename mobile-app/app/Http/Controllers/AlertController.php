<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\Pond;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AlertController extends Controller
{
    /**
     * Display alerts, statistics, and filters based on the user's role.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Base query: restrict farmers to their own ponds.
        $baseQuery = Alert::query();

        if ($user->isFarmer()) {
            $baseQuery->whereHas('pond', function ($pondQuery) use ($user) {
                $pondQuery->where('farmer_id', $user->id);
            });
        } elseif (!$user->isAdmin()) {
            abort(403);
        }

        // Calculate statistics independently of the selected filters.
        $stats = [
            'total' => (clone $baseQuery)->count(),

            'active' => (clone $baseQuery)
                ->where('status', 'active')
                ->count(),

            'critical' => (clone $baseQuery)
                ->where('severity', 'critical')
                ->count(),

            'acknowledged' => (clone $baseQuery)
                ->where('status', 'acknowledged')
                ->count(),

            'resolved' => (clone $baseQuery)
                ->where('status', 'resolved')
                ->count(),
        ];

        // Validate filter inputs.
        $filters = $request->validate([
            'pond_id' => ['nullable', 'integer'],
            'severity' => [
                'nullable',
                Rule::in(['warning', 'critical']),
            ],
            'status' => [
                'nullable',
                Rule::in(['active', 'acknowledged', 'resolved']),
            ],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        // Build the filtered alert query.
        $query = (clone $baseQuery)->with([
            'pond',
            'sensor',
            'acknowledgedBy',
            'resolvedBy',
        ]);

        if (!empty($filters['pond_id'])) {
            $query->where('pond_id', $filters['pond_id']);
        }

        if (!empty($filters['severity'])) {
            $query->where('severity', $filters['severity']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($searchQuery) use ($search) {
                $searchQuery->whereHas('pond', function ($pondQuery) use ($search) {
                    $pondQuery->where('pond_name', 'like', "%{$search}%");
                })->orWhereHas('sensor', function ($sensorQuery) use ($search) {
                    $sensorQuery->where('sensor_code', 'like', "%{$search}%");
                });
            });
        }

        $alerts = $query->latest()->paginate(15)->withQueryString();

        // Only show ponds the current user is authorized to access.
        $pondsQuery = Pond::query();

        if ($user->isFarmer()) {
            $pondsQuery->where('farmer_id', $user->id);
        }

        $ponds = $pondsQuery->orderBy('pond_name')->get();

        return view('alerts.index', compact(
            'alerts',
            'ponds',
            'filters',
            'stats'
        ));
    }

    /**
     * Display the full details of a specific alert.
     */
    public function show(Request $request, Alert $alert)
    {
        $user = $request->user();

        // Farmers can only view alerts from their own ponds.
        if ($user->isFarmer()) {
            abort_unless(
                $alert->pond()->where('farmer_id', $user->id)->exists(),
                403
            );
        } elseif (!$user->isAdmin()) {
            abort(403);
        }

        // Load related information for the details page.
        $alert->load([
            'pond',
            'sensor',
            'sensorReading',
            'acknowledgedBy',
            'resolvedBy',
        ]);

        return view('alerts.show', compact('alert'));
    }

    /**
     * Allow farmers to acknowledge alerts from their own ponds.
     */
    public function acknowledge(Request $request, Alert $alert)
    {
        $user = $request->user();

        abort_unless($user->isFarmer(), 403);

        abort_unless(
            $alert->pond()->where('farmer_id', $user->id)->exists(),
            403
        );

        if ($alert->status !== 'active') {
            return back()->with(
                'error',
                'Only active alerts can be acknowledged.'
            );
        }

        // Capture the previous alert status.
        $oldValues = [
            'status' => $alert->status,
            'acknowledged_by' => $alert->acknowledged_by,
            'acknowledged_at' => $alert->acknowledged_at,
        ];

        // Update the alert.
        $alert->update([
            'status' => 'acknowledged',
            'acknowledged_by' => $user->id,
            'acknowledged_at' => now(),
        ]);

        // Record the action in the audit logs.
        app(AuditLogService::class)->log(
            'acknowledged',
            'Alerts',
            "Alert #{$alert->id} for pond '{$alert->pond->pond_name}' was acknowledged by {$user->name}.",
            $alert,
            $oldValues,
            [
                'status' => $alert->status,
                'acknowledged_by' => $alert->acknowledged_by,
                'acknowledged_at' => $alert->acknowledged_at,
            ]
        );

        return redirect()->route('alerts.index')
            ->with('success', 'Alert acknowledged successfully.');
    }

    /**
     * Allow administrators to resolve alerts.
     */
    public function resolve(Request $request, Alert $alert)
    {
        $user = $request->user();

        abort_unless($user->isAdmin(), 403);

        if (!in_array($alert->status, ['active', 'acknowledged'])) {
            return back()->with(
                'error',
                'This alert has already been resolved.'
            );
        }

        // Capture the previous alert status.
        $oldValues = [
            'status' => $alert->status,
            'resolved_by' => $alert->resolved_by,
            'resolved_at' => $alert->resolved_at,
        ];

        // Update the alert.
        $alert->update([
            'status' => 'resolved',
            'resolved_by' => $user->id,
            'resolved_at' => now(),
        ]);

        // Record the action in the audit logs.
        app(AuditLogService::class)->log(
            'resolved',
            'Alerts',
            "Alert #{$alert->id} for pond '{$alert->pond->pond_name}' was resolved by {$user->name}.",
            $alert,
            $oldValues,
            [
                'status' => $alert->status,
                'resolved_by' => $alert->resolved_by,
                'resolved_at' => $alert->resolved_at,
            ]
        );

        return redirect()->route('alerts.index')
            ->with('success', 'Alert resolved successfully.');
    }

        /**
         * Allow administrators and farmers to clear resolved alerts.
         * Farmers can only clear alerts belonging to their own ponds.
         */
        public function clearResolved(Request $request)
        {
            $user = $request->user();

            abort_unless($user->isAdmin() || $user->isFarmer(), 403);

            $deletedCount = DB::transaction(function () use ($user) {
                $resolvedAlerts = Alert::where('status', 'resolved');

                // Restrict farmers to their own ponds.
                if ($user->isFarmer()) {
                    $resolvedAlerts->whereHas('pond', function ($pondQuery) use ($user) {
                        $pondQuery->where('farmer_id', $user->id);
                    });
                }

                $count = $resolvedAlerts->count();

                if ($count > 0) {
                    $resolvedAlerts->delete();

                    app(AuditLogService::class)->log(
                        'cleared_resolved',
                        'Alerts',
                        "{$user->name} cleared {$count} resolved alert record(s).",
                        null,
                        null,
                        [
                            'deleted_count' => $count,
                            'status' => 'resolved',
                        ]
                    );
                }

                return $count;
            });

            if ($deletedCount === 0) {
                return redirect()->route('alerts.index')
                    ->with('error', 'There are no resolved alerts to clear.');
            }

            return redirect()->route('alerts.index')
                ->with(
                    'success',
                    "Successfully cleared {$deletedCount} resolved alert record(s)."
                );
        }
}
