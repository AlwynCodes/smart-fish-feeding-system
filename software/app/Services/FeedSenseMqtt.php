<?php

namespace App\Services;

use App\Models\Feeder;
use App\Models\FeederStatus;
use App\Models\MobileFeedEvent;
use App\Notifications\ScheduledFeedNotification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\MqttClient;

class FeedSenseMqtt
{
    public function publishFeed(
        string $deviceId,
        string $commandId,
        float $portionGrams,
        int $durationMs,
        ?string $passcode = null
    ): void {
        $client = $this->client('feed-' . Str::random(12));
        $client->connect($this->settings(), true);

        try {
            $payloadData = [
                'command_id' => $commandId,
                'action' => 'feed',
                'portion_g' => $portionGrams,
                'duration_ms' => $durationMs,
                'issued_at' => now()->toIso8601String(),
            ];
            if ($passcode !== null && $passcode !== '') {
                $payloadData['passcode'] = $passcode;
            }

            $payload = json_encode($payloadData, JSON_THROW_ON_ERROR);

            $client->publish(
                "feedsense/{$deviceId}/cmd/feed",
                $payload,
                MqttClient::QOS_AT_LEAST_ONCE,
                false
            );
            $client->loop(true, true, 2);
        } finally {
            if ($client->isConnected()) {
                $client->disconnect();
            }
        }
    }

    public function publishControl(string $deviceId, array $commandPayload): void
    {
        $client = $this->client('ctrl-' . Str::random(12));
        $client->connect($this->settings(), true);

        try {
            $payload = json_encode([
                'command_id' => $commandPayload['command_id'] ?? (string) Str::uuid(),
                ...$commandPayload,
                'issued_at' => now()->toIso8601String(),
            ], JSON_THROW_ON_ERROR);

            $client->publish(
                "feedsense/{$deviceId}/cmd/feed",
                $payload,
                MqttClient::QOS_AT_LEAST_ONCE,
                false
            );
            $client->loop(true, true, 2);
        } finally {
            if ($client->isConnected()) {
                $client->disconnect();
            }
        }
    }

    public function listen(): never
    {
        while (true) {
            $client = $this->client('feedsense-status-worker');

            try {
                $client->connect($this->settings(), true);
                $client->subscribe('feedsense/+/status', function (string $topic, string $message): void {
                    $this->storeStatus($topic, $message);
                }, MqttClient::QOS_AT_LEAST_ONCE);
                $client->subscribe('feedsense/+/event/feed', function (string $topic, string $message): void {
                    $this->storeFeedResult($topic, $message);
                }, MqttClient::QOS_AT_LEAST_ONCE);
                $client->subscribe('feedsense/+/event/wifi', function (string $topic, string $message): void {
                    $this->storeWifiScan($topic, $message);
                }, MqttClient::QOS_AT_LEAST_ONCE);
                Log::info('MQTT status listener connected and subscribed to feeder status and events.');

                while ($client->isConnected()) {
                    $client->loop(true, false, 5);
                }
            } catch (\Throwable $exception) {
                Log::warning('MQTT listener disconnected; retrying.', [
                    'exception' => $exception::class,
                    'reason' => $exception instanceof \PhpMqtt\Client\Exceptions\ConnectingToBrokerFailedException
                        ? $exception->getMessage()
                        : 'Connection or subscription failed.',
                ]);
            } finally {
                if ($client->isConnected()) {
                    $client->disconnect();
                }
            }

            sleep(3);
        }
    }

    private function client(string $clientId): MqttClient
    {
        return new MqttClient(
            config('services.feedsense.mqtt_host'),
            (int) config('services.feedsense.mqtt_port'),
            $clientId,
            MqttClient::MQTT_3_1_1
        );
    }

    private function settings(): ConnectionSettings
    {
        return (new ConnectionSettings())
            ->setUsername(config('services.feedsense.mqtt_username'))
            ->setPassword(config('services.feedsense.mqtt_password'))
            ->setUseTls(true)
            ->setTlsVerifyPeer(true)
            ->setTlsVerifyPeerName(true)
            ->setConnectTimeout(8)
            ->setKeepAliveInterval(30);
    }

    private function storeStatus(string $topic, string $message): void
    {
        if (! preg_match('#^feedsense/([a-zA-Z0-9_-]+)/status$#', $topic, $matches)) {
            return;
        }

        try {
            $payload = json_decode($message, true, 16, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return;
        }

        FeederStatus::updateOrCreate(
            ['device_id' => $matches[1]],
            ['online' => (bool) ($payload['online'] ?? false), 'payload' => $payload, 'last_seen_at' => now()]
        );

        if (array_key_exists('sleeping', $payload)) {
            Feeder::where('device_id', $matches[1])->update([
                'is_sleeping' => (bool) $payload['sleeping'],
            ]);
        }
    }

    private function storeFeedResult(string $topic, string $message): void
    {
        if (! preg_match('#^feedsense/([a-zA-Z0-9_-]+)/event/feed$#', $topic, $matches)) {
            return;
        }

        try {
            $payload = json_decode($message, true, 16, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return;
        }

        $commandId = $payload['command_id'] ?? null;
        $result = $payload['result'] ?? null;
        if (! is_string($commandId) || ! in_array($result, ['started', 'completed', 'failed'], true)) {
            return;
        }

        $event = MobileFeedEvent::where('command_id', $commandId)
            ->where('device_id', $matches[1])
            ->first();

        if (! $event) {
            return;
        }

        $wasTerminal = in_array($event->result, ['completed', 'failed'], true);
        $event->update(['result' => $result]);

        if (! $wasTerminal && $event->source === 'scheduled'
            && in_array($result, ['completed', 'failed'], true)) {
            $event->user?->notify(new ScheduledFeedNotification($event->refresh()));
        }
    }

    private function storeWifiScan(string $topic, string $message): void
    {
        if (! preg_match('#^feedsense/([a-zA-Z0-9_-]+)/event/wifi$#', $topic, $matches)) {
            return;
        }

        try {
            $payload = json_decode($message, true, 16, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return;
        }

        $networks = is_array($payload['networks'] ?? null) ? $payload['networks'] : [];
        Cache::put("wifi_scan:{$matches[1]}", $networks, now()->addMinutes(3));
    }
}
