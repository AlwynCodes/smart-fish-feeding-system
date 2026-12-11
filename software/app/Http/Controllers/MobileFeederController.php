<?php

namespace App\Http\Controllers;

use App\Models\Feeder;
use App\Models\FeederStatus;
use App\Models\MobileFeedEvent;
use App\Models\User;
use App\Services\FeedSenseMqtt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class MobileFeederController extends Controller
{
    public static function formatFeeder(Feeder $feeder): array
    {
        $status = FeederStatus::find($feeder->device_id);
        $online = $status
            && $status->online
            && $status->last_seen_at?->greaterThan(now()->subSeconds(60));

        $sleeping = $online
            ? (bool) ($status?->payload['sleeping'] ?? $feeder->is_sleeping)
            : (bool) $feeder->is_sleeping;

        return [
            'id' => $feeder->id,
            'device_id' => $feeder->device_id,
            'name' => $feeder->name,
            'nickname' => $feeder->pivot?->nickname ?: $feeder->name,
            'milliseconds_per_gram' => (float) $feeder->milliseconds_per_gram,
            'default_portion_g' => (float) $feeder->default_portion_g,
            'is_sleeping' => $sleeping,
            'night_sleep_enabled' => (bool) $feeder->night_sleep_enabled,
            'night_sleep_start' => $feeder->night_sleep_start,
            'night_sleep_end' => $feeder->night_sleep_end,
            'online' => (bool) $online,
            'feeding' => (bool) ($status?->payload['feeding'] ?? false),
            'food_percent' => $status?->payload['food_percent'] ?? null,
            'wifi_ssid' => $status?->payload['wifi_ssid'] ?? null,
            'ip' => $status?->payload['ip'] ?? null,
            'mac' => $status?->payload['mac'] ?? null,
            'last_seen_at' => $status?->last_seen_at,
            'next_feed' => MobileScheduleController::nextFeeding($feeder->device_id)
                ?? ($status?->payload['next_feed'] ?? null),
            'passcode' => $feeder->passcodePlain(),
        ];
    }

    public function index(Request $request): JsonResponse
    {
        Feeder::ensureDefaultFeeder();
        $user = $request->user();
        $active = $user->resolveActiveFeeder();
        $feeders = $user->feeders()->orderBy('feeder_user.id')->get();

        return response()->json([
            'paired' => $feeders->isNotEmpty(),
            'active_feeder_id' => $active?->id,
            'feeders' => $feeders->map(fn (Feeder $f) => self::formatFeeder($f))->values(),
            'account' => [
                'name' => $user->name,
                'email' => $user->email,
                'preferred_portion_g' => (float) ($user->preferred_portion_g ?: ($active?->default_portion_g ?? 20.0)),
            ],
        ]);
    }

    public function pair(Request $request): JsonResponse
    {
        Feeder::ensureDefaultFeeder();

        $data = $request->validate([
            'device_id' => ['required', 'string', 'max:64', 'regex:/^[a-zA-Z0-9_-]+$/'],
            'passcode' => ['required', 'string', 'min:4', 'max:32'],
            'nickname' => ['nullable', 'string', 'max:80'],
        ]);

        $deviceId = trim($data['device_id']);
        $feeder = Feeder::where('device_id', $deviceId)->first();

        if (! $feeder) {
            $defaultPasscode = (string) config('services.feedsense.default_passcode', '123456');
            if (! hash_equals($defaultPasscode, $data['passcode'])) {
                return response()->json([
                    'message' => 'Feeder ID not found or passcode does not match.',
                ], 422);
            }

            $feeder = Feeder::create([
                'device_id' => $deviceId,
                'name' => $data['nickname'] ?: ('Feeder ' . $deviceId),
                'passcode_encrypted' => $defaultPasscode,
                'milliseconds_per_gram' => (float) config('services.feedsense.milliseconds_per_gram', 28.22),
                'default_portion_g' => 20.0,
            ]);
        } elseif (! $feeder->verifyPasscode($data['passcode'])) {
            return response()->json([
                'message' => 'Invalid feeder passcode. Credentials must match the feeder to connect.',
            ], 422);
        }

        $user = $request->user();
        $existingPivot = $user->feeders()->where('feeders.id', $feeder->id)->first();
        $nickname = ! empty($data['nickname'])
            ? trim($data['nickname'])
            : ($existingPivot?->pivot?->nickname ?: $feeder->name);

        $user->feeders()->syncWithoutDetaching([
            $feeder->id => ['nickname' => $nickname],
        ]);
        $user->update(['active_feeder_id' => $feeder->id]);

        $pairedFeeder = $user->feeders()->where('feeders.id', $feeder->id)->firstOrFail();

        return response()->json([
            'message' => 'Feeder connected to your account.',
            'feeder' => self::formatFeeder($pairedFeeder),
        ]);
    }

    public function select(Request $request): JsonResponse
    {
        $data = $request->validate([
            'feeder_id' => ['required', 'integer'],
        ]);

        $user = $request->user();
        $feeder = $user->feeders()->where('feeders.id', $data['feeder_id'])->first();
        if (! $feeder) {
            return response()->json(['message' => 'You do not have access to that feeder.'], 403);
        }

        $user->update(['active_feeder_id' => $feeder->id]);

        return response()->json([
            'message' => 'Switched active feeder.',
            'feeder' => self::formatFeeder($feeder),
        ]);
    }

    public function unpair(Request $request, Feeder $feeder): JsonResponse
    {
        $user = $request->user();
        $this->authorizeFeeder($user, $feeder);

        $user->feeders()->detach($feeder->id);
        $nextActive = $user->resolveActiveFeeder();

        return response()->json([
            'message' => 'Feeder removed from your account.',
            'active_feeder_id' => $nextActive?->id,
        ]);
    }

    public function updateSettings(Request $request, Feeder $feeder): JsonResponse
    {
        $user = $request->user();
        $this->authorizeFeeder($user, $feeder);

        $data = $request->validate([
            'nickname' => ['nullable', 'string', 'max:80'],
            'default_portion_g' => ['nullable', 'numeric', 'min:1', 'max:500'],
        ]);

        if (array_key_exists('nickname', $data) && $data['nickname'] !== null && trim($data['nickname']) !== '') {
            $user->feeders()->updateExistingPivot($feeder->id, [
                'nickname' => trim($data['nickname']),
            ]);
        }

        if (array_key_exists('default_portion_g', $data) && $data['default_portion_g'] !== null) {
            $portion = round((float) $data['default_portion_g'], 2);
            $feeder->update(['default_portion_g' => $portion]);
            $user->update(['preferred_portion_g' => $portion]);
        }

        $updated = $user->feeders()->where('feeders.id', $feeder->id)->firstOrFail();

        return response()->json([
            'message' => 'Feeder preferences saved.',
            'feeder' => self::formatFeeder($updated),
        ]);
    }

    public function updatePasscode(Request $request, Feeder $feeder, FeedSenseMqtt $mqtt): JsonResponse
    {
        $user = $request->user();
        $this->authorizeFeeder($user, $feeder);

        $data = $request->validate([
            'current_passcode' => ['required', 'string'],
            'new_passcode' => ['required', 'string', 'min:4', 'max:32', 'confirmed'],
        ]);

        if (! $feeder->verifyPasscode($data['current_passcode'])) {
            return response()->json([
                'message' => 'Current feeder passcode does not match.',
            ], 422);
        }

        $feeder->update([
            'passcode_encrypted' => $data['new_passcode'],
        ]);

        $mqttSynced = true;
        try {
            $mqtt->publishControl($feeder->device_id, [
                'action' => 'set_passcode',
                'current_passcode' => $data['current_passcode'],
                'new_passcode' => $data['new_passcode'],
            ]);
        } catch (\Throwable $exception) {
            $mqttSynced = false;
            Log::warning('Feeder passcode updated in DB, but MQTT sync could not be published.', [
                'device_id' => $feeder->device_id,
                'exception' => $exception::class,
            ]);
        }

        $updated = $user->feeders()->where('feeders.id', $feeder->id)->firstOrFail();

        return response()->json([
            'message' => $mqttSynced
                ? 'Feeder passcode updated and sent to device.'
                : 'Feeder passcode saved. Connect over Cloud or Bluetooth to sync hardware.',
            'mqtt_synced' => $mqttSynced,
            'feeder' => self::formatFeeder($updated),
        ]);
    }

    public function calibrateTest(Request $request, Feeder $feeder, FeedSenseMqtt $mqtt): JsonResponse
    {
        $user = $request->user();
        $this->authorizeFeeder($user, $feeder);

        $data = $request->validate([
            'portion_g' => ['required', 'numeric', 'min:1', 'max:500'],
        ]);

        if ($feeder->is_sleeping) {
            return response()->json([
                'message' => 'Wake the feeder from Sleep Mode before running a test dose.',
            ], 409);
        }

        $portionGrams = (float) $data['portion_g'];
        $durationMs = $feeder->durationForGrams($portionGrams);
        $commandId = (string) Str::uuid();

        $event = MobileFeedEvent::create([
            'user_id' => $user->id,
            'device_id' => $feeder->device_id,
            'portion_g' => $portionGrams,
            'result' => 'queued',
            'command_id' => $commandId,
            'source' => 'manual',
        ]);

        try {
            $mqtt->publishFeed(
                $feeder->device_id,
                $commandId,
                $portionGrams,
                $durationMs,
                $feeder->passcodePlain()
            );
        } catch (\Throwable $exception) {
            $event->update(['result' => 'failed']);
            Log::warning('Calibration test feed could not be published.', [
                'exception' => $exception::class,
            ]);

            return response()->json([
                'message' => 'Could not reach the cloud feeder broker for test dose.',
                'duration_ms' => $durationMs,
            ], 503);
        }

        return response()->json([
            'message' => "Test dose sent ({$durationMs} ms). Weigh the dispensed pellets and enter the actual grams.",
            'duration_ms' => $durationMs,
            'target_portion_g' => $portionGrams,
            'milliseconds_per_gram' => (float) $feeder->milliseconds_per_gram,
        ], 202);
    }

    public function calibrateSave(Request $request, Feeder $feeder): JsonResponse
    {
        $user = $request->user();
        $this->authorizeFeeder($user, $feeder);

        $data = $request->validate([
            'test_duration_ms' => ['nullable', 'numeric', 'min:100', 'max:60000', 'required_without:milliseconds_per_gram'],
            'actual_grams' => ['nullable', 'numeric', 'min:0.5', 'max:2000', 'required_with:test_duration_ms'],
            'milliseconds_per_gram' => ['nullable', 'numeric', 'min:5', 'max:2000'],
        ]);

        if (! empty($data['test_duration_ms']) && ! empty($data['actual_grams'])) {
            $newRate = round(((float) $data['test_duration_ms']) / ((float) $data['actual_grams']), 2);
        } else {
            $newRate = round((float) $data['milliseconds_per_gram'], 2);
        }

        $newRate = max(5.0, min(2000.0, $newRate));
        $feeder->update(['milliseconds_per_gram' => $newRate]);

        $updated = $user->feeders()->where('feeders.id', $feeder->id)->firstOrFail();

        return response()->json([
            'message' => "Calibration saved ({$newRate} ms per gram).",
            'milliseconds_per_gram' => $newRate,
            'feeder' => self::formatFeeder($updated),
        ]);
    }

    public function updateSleep(Request $request, Feeder $feeder, FeedSenseMqtt $mqtt): JsonResponse
    {
        $user = $request->user();
        $this->authorizeFeeder($user, $feeder);

        $data = $request->validate([
            'is_sleeping' => ['required', 'boolean'],
            'night_sleep_enabled' => ['nullable', 'boolean'],
            'night_sleep_start' => ['nullable', 'date_format:H:i'],
            'night_sleep_end' => ['nullable', 'date_format:H:i'],
        ]);

        $updates = [
            'is_sleeping' => (bool) $data['is_sleeping'],
        ];
        if (array_key_exists('night_sleep_enabled', $data) && $data['night_sleep_enabled'] !== null) {
            $updates['night_sleep_enabled'] = (bool) $data['night_sleep_enabled'];
        }
        if (! empty($data['night_sleep_start'])) {
            $updates['night_sleep_start'] = $data['night_sleep_start'];
        }
        if (! empty($data['night_sleep_end'])) {
            $updates['night_sleep_end'] = $data['night_sleep_end'];
        }

        $feeder->update($updates);

        $status = FeederStatus::find($feeder->device_id);
        if ($status) {
            $payload = $status->payload ?? [];
            $payload['sleeping'] = $feeder->is_sleeping;
            $status->update(['payload' => $payload]);
        }

        $mqttSynced = true;
        try {
            $mqtt->publishControl($feeder->device_id, [
                'action' => 'set_sleep',
                'passcode' => $feeder->passcodePlain(),
                'sleeping' => (bool) $feeder->is_sleeping,
                'night_enabled' => (bool) $feeder->night_sleep_enabled,
                'night_start' => $feeder->night_sleep_start,
                'night_end' => $feeder->night_sleep_end,
            ]);
        } catch (\Throwable $exception) {
            $mqttSynced = false;
            Log::warning('Sleep mode saved in DB, but MQTT command could not be published.', [
                'device_id' => $feeder->device_id,
                'exception' => $exception::class,
            ]);
        }

        $updated = $user->feeders()->where('feeders.id', $feeder->id)->firstOrFail();

        return response()->json([
            'message' => $feeder->is_sleeping
                ? 'Eco Sleep mode enabled. LEDs and servo idle power are off.'
                : 'Feeder is awake and ready to dispense.',
            'mqtt_synced' => $mqttSynced,
            'feeder' => self::formatFeeder($updated),
        ]);
    }

    public function identify(Request $request, Feeder $feeder, FeedSenseMqtt $mqtt): JsonResponse
    {
        $user = $request->user();
        $this->authorizeFeeder($user, $feeder);

        try {
            $mqtt->publishControl($feeder->device_id, [
                'action' => 'identify',
                'passcode' => $feeder->passcodePlain(),
            ]);
        } catch (\Throwable $exception) {
            Log::warning('Identify command could not be published.', [
                'device_id' => $feeder->device_id,
                'exception' => $exception::class,
            ]);

            return response()->json([
                'message' => 'Could not reach cloud broker. Try Bluetooth mode if nearby.',
            ], 503);
        }

        return response()->json([
            'message' => "Blinking LEDs on {$feeder->device_id} for 3.5 seconds.",
        ]);
    }

    public function discover(Request $request): JsonResponse
    {
        $user = $request->user();
        $pairedIds = $user->feeders()->pluck('feeders.device_id')->all();

        $onlineFeeders = FeederStatus::query()
            ->where('online', true)
            ->where('last_seen_at', '>=', now()->subMinutes(5))
            ->whereNotIn('device_id', $pairedIds)
            ->orderByDesc('last_seen_at')
            ->get()
            ->map(fn (FeederStatus $status) => [
                'device_id' => $status->device_id,
                'mac' => $status->payload['mac'] ?? null,
                'wifi_ssid' => $status->payload['wifi_ssid'] ?? null,
                'last_seen_at' => $status->last_seen_at,
            ])
            ->values();

        return response()->json([
            'feeders' => $onlineFeeders,
        ]);
    }

    public function scanWifi(Request $request, Feeder $feeder, FeedSenseMqtt $mqtt): JsonResponse
    {
        $user = $request->user();
        $this->authorizeFeeder($user, $feeder);

        Cache::forget("wifi_scan:{$feeder->device_id}");

        try {
            $mqtt->publishControl($feeder->device_id, [
                'action' => 'scan_wifi',
                'passcode' => $feeder->passcodePlain(),
            ]);
        } catch (\Throwable $exception) {
            Log::warning('Wi-Fi scan command could not be published.', [
                'device_id' => $feeder->device_id,
                'exception' => $exception::class,
            ]);

            return response()->json([
                'message' => 'Could not reach cloud broker. Try Bluetooth mode if nearby.',
            ], 503);
        }

        $networks = null;
        for ($i = 0; $i < 8; $i++) {
            usleep(500_000);
            $cached = Cache::get("wifi_scan:{$feeder->device_id}");
            if (is_array($cached)) {
                $networks = $cached;
                break;
            }
        }

        return response()->json([
            'networks' => $networks ?? [],
            'pending' => $networks === null,
        ]);
    }

    public function wifiNetworks(Request $request, Feeder $feeder): JsonResponse
    {
        $user = $request->user();
        $this->authorizeFeeder($user, $feeder);

        $networks = Cache::get("wifi_scan:{$feeder->device_id}");

        return response()->json([
            'networks' => is_array($networks) ? $networks : [],
            'pending' => ! is_array($networks),
        ]);
    }

    public function updateWifi(Request $request, Feeder $feeder, FeedSenseMqtt $mqtt): JsonResponse
    {
        $user = $request->user();
        $this->authorizeFeeder($user, $feeder);

        $data = $request->validate([
            'ssid' => ['required', 'string', 'max:64'],
            'password' => ['nullable', 'string', 'max:64'],
        ]);

        try {
            $mqtt->publishControl($feeder->device_id, [
                'action' => 'set_wifi',
                'ssid' => trim($data['ssid']),
                'password' => (string) ($data['password'] ?? ''),
                'passcode' => $feeder->passcodePlain(),
            ]);
        } catch (\Throwable $exception) {
            Log::warning('Wi-Fi update command could not be published.', [
                'device_id' => $feeder->device_id,
                'exception' => $exception::class,
            ]);

            return response()->json([
                'message' => 'Could not reach cloud broker. Use Bluetooth mode nearby to switch Wi-Fi.',
            ], 503);
        }

        return response()->json([
            'message' => "Sent Wi-Fi credentials for \"{$data['ssid']}\" to {$feeder->device_id}. The feeder is switching networks now.",
        ]);
    }

    public function updateAccount(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id),
            ],
            'current_password' => ['nullable', 'required_with:new_password', 'current_password'],
            'new_password' => ['nullable', 'string', Password::min(8)->mixedCase()->numbers(), 'confirmed'],
        ]);

        $updates = [
            'name' => trim($data['name']),
            'email' => trim($data['email']),
        ];

        if (! empty($data['new_password'])) {
            $updates['password'] = $data['new_password'];
        }

        $user->update($updates);

        return response()->json([
            'message' => ! empty($data['new_password'])
                ? 'Account profile and login password updated.'
                : 'Account profile updated.',
            'account' => [
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    private function authorizeFeeder(User $user, Feeder $feeder): void
    {
        abort_unless(
            $user->feeders()->where('feeders.id', $feeder->id)->exists(),
            403,
            'You do not have access to this feeder.'
        );
    }
}
