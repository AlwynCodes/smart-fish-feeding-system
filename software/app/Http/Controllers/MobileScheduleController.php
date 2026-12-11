<?php

namespace App\Http\Controllers;

use App\Models\MobileFeedSchedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class MobileScheduleController extends Controller
{
    private const WEEKDAYS = [
        'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday',
    ];

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $activeFeeder = $user->resolveActiveFeeder();
        if (! $activeFeeder) {
            return response()->json([]);
        }

        return response()->json(
            MobileFeedSchedule::query()
                ->where('user_id', $user->id)
                ->where('device_id', $activeFeeder->device_id)
                ->orderBy('scheduled_time')
                ->orderBy('id')
                ->get(['id', 'device_id', 'name', 'portion_g', 'scheduled_time', 'days_of_week', 'is_active'])
        );
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $activeFeeder = $user->resolveActiveFeeder();
        if (! $activeFeeder) {
            return response()->json([
                'message' => 'Connect a feeder first before creating feeding schedules.',
            ], 403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'portion_g' => ['required', 'numeric', 'min:1', 'max:500'],
            'scheduled_time' => ['required', 'date_format:H:i'],
            'days_of_week' => ['nullable', 'array', 'max:7'],
            'days_of_week.*' => ['required', 'string', Rule::in(self::WEEKDAYS)],
        ]);

        $schedule = MobileFeedSchedule::create([
            ...$data,
            'user_id' => $user->id,
            'device_id' => $activeFeeder->device_id,
            'days_of_week' => array_values(array_unique($data['days_of_week'] ?? [])) ?: null,
            'is_active' => true,
        ]);

        return response()->json($schedule, 201);
    }

    public function update(Request $request, MobileFeedSchedule $schedule): JsonResponse
    {
        abort_unless($schedule->user_id === $request->user()->id, 404);

        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        $schedule->update($data);

        return response()->json($schedule);
    }

    public function destroy(Request $request, MobileFeedSchedule $schedule): JsonResponse
    {
        abort_unless($schedule->user_id === $request->user()->id, 404);
        $schedule->delete();

        return response()->json(['deleted' => true]);
    }

    public static function nextFeeding(string $deviceId): ?string
    {
        $now = Carbon::now('Asia/Manila');
        $schedules = MobileFeedSchedule::query()
            ->where('device_id', $deviceId)
            ->where('is_active', true)
            ->get(['scheduled_time', 'days_of_week']);

        $next = null;
        foreach ($schedules as $schedule) {
            for ($offset = 0; $offset <= 7; $offset++) {
                $candidate = $now->copy()->addDays($offset)
                    ->setTimeFromTimeString($schedule->scheduled_time);
                $days = $schedule->days_of_week ?? [];

                if ($candidate->greaterThan($now)
                    && (empty($days) || in_array($candidate->format('l'), $days, true))
                    && ($next === null || $candidate->lessThan($next))) {
                    $next = $candidate;
                }
            }
        }

        if (! $next) {
            return null;
        }

        $day = $next->isSameDay($now) ? 'Today' : ($next->isTomorrow() ? 'Tomorrow' : $next->format('D'));

        return $day . ' · ' . $next->format('g:i A');
    }
}
