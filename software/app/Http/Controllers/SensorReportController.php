<?php

namespace App\Http\Controllers;

use App\Models\Pond;
use App\Models\SensorReading;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SensorReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Get ponds accessible to the logged-in user.
        $pondsQuery = Pond::query();

        if (!$user->isAdmin()) {
            $pondsQuery->where('farmer_id', $user->id);
        }

        $ponds = $pondsQuery->orderBy('pond_name')->get();

        // Validate report filters.
        $filters = $request->validate([
            'pond_id' => ['nullable', 'integer'],
            'sensor_type' => [
                'nullable',
                'in:dissolved_oxygen,water_temperature'
            ],
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date'
            ],
        ]);

        $timezone = 'Asia/Manila';

        $startDate = $filters['start_date']
            ?? Carbon::now($timezone)->subDays(6)->toDateString();

        $endDate = $filters['end_date']
            ?? Carbon::now($timezone)->toDateString();

        $sensorType = $filters['sensor_type'] ?? 'dissolved_oxygen';

        $start = Carbon::parse($startDate, $timezone)
            ->startOfDay()
            ->utc();

        $end = Carbon::parse($endDate, $timezone)
            ->endOfDay()
            ->utc();

        // Retrieve readings only from accessible ponds.
        $readingsQuery = SensorReading::with([
            'pond',
            'sensor',
        ])
            ->whereIn('pond_id', $ponds->pluck('id'))
            ->whereBetween('measured_at', [$start, $end])
            ->whereHas('sensor', function ($query) use ($sensorType) {
                $query->where('sensor_type', $sensorType);
            });

        // Apply optional pond filter.
        if (!empty($filters['pond_id'])) {
            $selectedPond = $ponds->firstWhere('id', $filters['pond_id']);

            if (!$selectedPond) {
                abort(403, 'You are not authorized to view this fishpond.');
            }

            $readingsQuery->where('pond_id', $selectedPond->id);
        } else {
            $selectedPond = null;
        }

        $readings = $readingsQuery
            ->orderBy('measured_at')
            ->get();

        // Calculate reading statistics.
        $totalReadings = $readings->count();

        $averageReading = $totalReadings > 0
            ? $readings->avg('value')
            : null;

        $minimumReading = $totalReadings > 0
            ? $readings->min('value')
            : null;

        $maximumReading = $totalReadings > 0
            ? $readings->max('value')
            : null;

        $unit = $sensorType === 'dissolved_oxygen'
            ? 'mg/L'
            : '°C';

        // Prepare chart data using Philippine local time.
        $chartLabels = $readings->map(function ($reading) use ($timezone) {
            return Carbon::parse($reading->measured_at)
                ->setTimezone($timezone)
                ->format('M d, Y h:i A');
        })->values();

        $chartValues = $readings
            ->pluck('value')
            ->values();

        // Summarize readings by pond.
        $pondSummaries = $readings
            ->groupBy('pond_id')
            ->map(function ($pondReadings) {
                return [
                    'pond_name' => $pondReadings->first()->pond->pond_name,
                    'total_readings' => $pondReadings->count(),
                    'average' => round($pondReadings->avg('value'), 3),
                    'minimum' => round($pondReadings->min('value'), 3),
                    'maximum' => round($pondReadings->max('value'), 3),
                ];
            })
            ->values();

        return view('sensors.reports.index', compact(
            'ponds',
            'readings',
            'totalReadings',
            'averageReading',
            'minimumReading',
            'maximumReading',
            'unit',
            'chartLabels',
            'chartValues',
            'pondSummaries',
            'selectedPond',
            'startDate',
            'endDate',
            'sensorType'
        ));
    }
}
