<?php

namespace App\Http\Controllers;

use App\Models\FeedingRecord;
use App\Models\Pond;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FeedingReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Get only the ponds the current user is allowed to access.
        $pondsQuery = Pond::query();

        if (!$user->isAdmin()) {
            $pondsQuery->where('farmer_id', $user->id);
        }

        $ponds = $pondsQuery->orderBy('pond_name')->get();

        // Validate report filters.
        $filters = $request->validate([
            'pond_id' => ['nullable', 'integer'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'period' => ['nullable', 'in:daily,weekly,monthly'],
        ]);

        $timezone = 'Asia/Manila';

        $startDate = $filters['start_date']
            ?? Carbon::now($timezone)->subDays(29)->toDateString();

        $endDate = $filters['end_date']
            ?? Carbon::now($timezone)->toDateString();

        $period = $filters['period'] ?? 'daily';

        // Convert Philippine date boundaries to UTC for database queries.
        $start = Carbon::parse($startDate, $timezone)->startOfDay()->utc();
        $end = Carbon::parse($endDate, $timezone)->endOfDay()->utc();

        // Start with records from authorized ponds only.
        $recordsQuery = FeedingRecord::with([
            'pond',
            'recordedBy',
            'feedingSchedule',
        ])
            ->whereIn('pond_id', $ponds->pluck('id'))
            ->whereBetween('fed_at', [$start, $end]);

        // Apply pond filter only if the pond belongs to the current user.
        if (!empty($filters['pond_id'])) {
            $selectedPond = $ponds->firstWhere('id', $filters['pond_id']);

            if (!$selectedPond) {
                abort(403, 'You are not authorized to view this fishpond.');
            }

            $recordsQuery->where('pond_id', $selectedPond->id);
        } else {
            $selectedPond = null;
        }

        $records = $recordsQuery
            ->orderByDesc('fed_at')
            ->get();

        // Overall feeding statistics.
        $totalFeed = $records->sum('quantity_kg');

        $totalRecords = $records->count();

        $manualFeed = $records
            ->where('feeding_method', 'manual')
            ->sum('quantity_kg');

        $automaticFeed = $records
            ->where('feeding_method', 'automatic')
            ->sum('quantity_kg');

        $manualCount = $records
            ->where('feeding_method', 'manual')
            ->count();

        $automaticCount = $records
            ->where('feeding_method', 'automatic')
            ->count();

        // Feeding consumption grouped by pond.
        $pondSummaries = $records
            ->groupBy('pond_id')
            ->map(function ($pondRecords) {
                return [
                    'pond_name' => $pondRecords->first()->pond->pond_name,
                    'total_feed' => $pondRecords->sum('quantity_kg'),
                    'feeding_count' => $pondRecords->count(),
                ];
            })
            ->values();

        // Feeding consumption grouped by feed type.
        $feedTypeSummaries = $records
            ->groupBy('feed_type')
            ->map(function ($feedRecords, $feedType) {
                return [
                    'feed_type' => $feedType,
                    'total_feed' => $feedRecords->sum('quantity_kg'),
                    'feeding_count' => $feedRecords->count(),
                ];
            })
            ->values();

        // Group feeding records for the consumption trend chart.
        $trendData = $records
            ->groupBy(function ($record) use ($period, $timezone) {
                $date = Carbon::parse($record->fed_at)->setTimezone($timezone);

                return match ($period) {
                    'weekly' => $date->startOfWeek()->toDateString(),
                    'monthly' => $date->format('Y-m'),
                    default => $date->toDateString(),
                };
            })
            ->map(function ($group) {
                return $group->sum('quantity_kg');
            })
            ->sortKeys();

        $trendLabels = $trendData->keys()->values();

        $trendValues = $trendData->values();

        return view('feeding.reports.index', compact(
            'ponds',
            'records',
            'totalFeed',
            'totalRecords',
            'manualFeed',
            'automaticFeed',
            'manualCount',
            'automaticCount',
            'pondSummaries',
            'feedTypeSummaries',
            'trendLabels',
            'trendValues',
            'selectedPond',
            'startDate',
            'endDate',
            'period'
        ));
    }
}
