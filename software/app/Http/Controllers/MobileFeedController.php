<?php

namespace App\Http\Controllers;

use App\Models\Feeder;
use App\Models\FeederStatus;
use App\Models\MobileFeedEvent;
use App\Services\FeedSenseMqtt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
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

        $user = $request->user();
        $activeFeeder = $user->resolveActiveFeeder();
        if (! $activeFeeder) {
            return response()->json([
                'data' => [],
                'next_cursor' => null,
                'has_more' => false,
            ]);
        }

        $query = MobileFeedEvent::query()
            ->where('user_id', $user->id)
            ->where('device_id', $activeFeeder->device_id);

        if (! empty($filters['source'])) {
            $query->where('source', $filters['source']);
        }
        if (! empty($filters['result'])) {
            $query->where('result', $filters['result']);
        }
        if (! empty($filters['from'])) {
            $query->where('created_at', '>=', Carbon::parse($filters['from'], 'Asia/Manila')->startOfDay());
        }
        if (! empty($filters['to'])) {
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
                ->latest()->limit(20)->get(['id', 'data', 'read_at', 'created_at'])
        );
    }

    public function markNotificationsRead(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications()
            ->where('type', \App\Notifications\ScheduledFeedNotification::class)
            ->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    public function status(Request $request): JsonResponse
    {
        Feeder::ensureDefaultFeeder();
        $activeFeeder = $request->user()->resolveActiveFeeder();
        if (! $activeFeeder) {
            return response()->json([
                'paired' => false,
                'online' => false,
                'sleeping' => false,
                'feeding' => false,
                'device_id' => null,
                'nickname' => null,
                'food_percent' => null,
                'next_feed' => null,
                'last_seen_at' => null,
            ]);
        }

        $deviceId = $activeFeeder->device_id;
        $status = FeederStatus::find($deviceId);
        $online = $status
            && $status->online
            && $status->last_seen_at?->greaterThan(now()->subSeconds(60));

        $sleeping = $online
            ? (bool) ($status?->payload['sleeping'] ?? $activeFeeder->is_sleeping)
            : (bool) $activeFeeder->is_sleeping;

        return response()->json([
            'paired' => true,
            'feeder_id' => $activeFeeder->id,
            'device_id' => $deviceId,
            'nickname' => $activeFeeder->pivot?->nickname ?: $activeFeeder->name,
            'milliseconds_per_gram' => (float) $activeFeeder->milliseconds_per_gram,
            'online' => (bool) $online,
            'sleeping' => $sleeping,
            'night_sleep_enabled' => (bool) $activeFeeder->night_sleep_enabled,
            'night_sleep_start' => $activeFeeder->night_sleep_start,
            'night_sleep_end' => $activeFeeder->night_sleep_end,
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
            'portion_g' => ['required', 'numeric', 'min:1', 'max:500'],
        ]);

        $user = $request->user();
        $activeFeeder = $user->resolveActiveFeeder();
        if (! $activeFeeder) {
            return response()->json([
                'message' => 'Connect and authenticate a feeder in Settings before feeding.',
            ], 403);
        }

        if ($activeFeeder->is_sleeping) {
            return response()->json([
                'message' => 'Feeder is in Eco Sleep mode. Wake it up before feeding.',
            ], 409);
        }

        $deviceId = $activeFeeder->device_id;
        $commandId = (string) Str::uuid();
        $portionGrams = round((float) $data['portion_g'], 2);
        $durationMs = $activeFeeder->durationForGrams($portionGrams);

        $user->update(['preferred_portion_g' => $portionGrams]);

        $event = MobileFeedEvent::create([
            'user_id' => $user->id,
            'device_id' => $deviceId,
            'portion_g' => $portionGrams,
            'result' => 'queued',
            'command_id' => $commandId,
            'source' => 'manual',
        ]);

        try {
            $mqtt->publishFeed(
                $deviceId,
                $commandId,
                $portionGrams,
                $durationMs,
                $activeFeeder->passcodePlain()
            );
        } catch (\Throwable $exception) {
            $event->update(['result' => 'failed']);
            Log::warning('Feed command could not be published to MQTT broker.', [
                'exception' => $exception::class,
            ]);

            return response()->json(['message' => 'Could not reach the cloud feeder broker.'], 503);
        }

        return response()->json($event, 202);
    }
}
