<?php

namespace App\Http\Controllers;

use App\Models\MobileFeedEvent;
use App\Models\MobileFeedSchedule;
use App\Models\FeederStatus;
use App\Services\FeedSenseMqtt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class MobileFeedController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'source' => ['nullable', Rule::in(['manual', 'scheduled'])],
            'result' => ['nullable', Rule::in(['queued', 'started', 'completed', 'failed'])],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'cursor' => ['nullable', 'string', 'max:2048'],
        ]);

        $query = MobileFeedEvent::query()->where('user_id', $request->user()->id);
        if (!empty($filters['source'])) $query->where('source', $filters['source']);
        if (!empty($filters['result'])) $query->where('result', $filters['result']);
        if (!empty($filters['from'])) {
            $query->where('created_at', '>=', Carbon::parse($filters['from'], 'Asia/Manila')->startOfDay());
        }
        if (!empty($filters['to'])) {
            $query->where('created_at', '<=', Carbon::parse($filters['to'], 'Asia/Manila')->endOfDay());
        }

        $events = $query->orderByDesc('created_at')->orderByDesc('id')->cursorPaginate(25);

        return response()->json([
            'data' => $events->items(),
            'next_cursor' => $events->nextCursor()?->encode(),
            'has_more' => $events->hasMorePages(),
        ]);
    }

    public function notifications(Request $request): JsonResponse
    {
        return response()->json(
            $request->user()->notifications()
                ->where('type', \App\Notifications\ScheduledFeedNotification::class)
                ->latest()->limit(10)->get(['id', 'data', 'read_at', 'created_at'])
        );
    }

    public function status(): JsonResponse
    {
        $deviceId = config('services.feedsense.device_id');
        $status = FeederStatus::find($deviceId);
        $online = $status
            && $status->online
            && $status->last_seen_at?->greaterThan(now()->subSeconds(45));

        return response()->json([
            'online' => (bool) $online,
            'last_seen_at' => $status?->last_seen_at,
            'food_percent' => $status?->payload['food_percent'] ?? null,
            'next_feed' => MobileScheduleController::nextFeeding($deviceId)
                ?? ($status?->payload['next_feed'] ?? null),
            'feeding' => (bool) ($status?->payload['feeding'] ?? false),
        ]);
    }

    public function store(Request $request, FeedSenseMqtt $mqtt): JsonResponse
    {
        $data = $request->validate([
            'portion_g' => ['required', 'numeric', 'min:1', 'max:200'],
        ]);

        $deviceId = config('services.feedsense.device_id');
        $commandId = (string) Str::uuid();
        $portionGrams = (float) $data['portion_g'];
        $durationMs = (int) round($portionGrams * config('services.feedsense.milliseconds_per_gram'));
        $durationMs = min(60_000, max(100, $durationMs));

        $event = MobileFeedEvent::create([
            'user_id' => $request->user()->id,
            'device_id' => $deviceId,
            'portion_g' => $portionGrams,
            'result' => 'queued',
            'command_id' => $commandId,
            'source' => 'manual',
        ]);

        try {
            $mqtt->publishFeed($deviceId, $commandId, $portionGrams, $durationMs);
        } catch (\Throwable $exception) {
            $event->update(['result' => 'failed']);
            Log::warning('Feed command could not be published to mqtty.', [
                'exception' => $exception::class,
            ]);

            return response()->json(['message' => 'Could not reach the cloud feeder broker.'], 503);
        }

        return response()->json($event, 202);
    }
}
