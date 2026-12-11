<?php

namespace App\Console\Commands;

use App\Models\Feeder;
use App\Models\FeederStatus;
use App\Models\MobileFeedEvent;
use App\Models\MobileFeedSchedule;
use App\Notifications\ScheduledFeedNotification;
use App\Services\FeedSenseMqtt;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class RunMobileFeedSchedules extends Command
{
    protected $signature = 'feedsense:run-mobile-feed-schedules';

    protected $description = 'Send due mobile app feeding schedules to the feeder.';

    public function handle(FeedSenseMqtt $mqtt): int
    {
        $now = Carbon::now('Asia/Manila')->startOfMinute();
        $weekday = $now->format('l');
        $slot = $now->toDateTimeString();
        $fallbackRate = (float) config('services.feedsense.milliseconds_per_gram', 28.22);

        $expired = MobileFeedEvent::query()
            ->with('user')
            ->where('source', 'scheduled')
            ->whereIn('result', ['queued', 'started'])
            ->where('created_at', '<', now()->subMinutes(2))
            ->get();

        foreach ($expired as $event) {
            $event->update(['result' => 'failed']);
            $event->user?->notify(new ScheduledFeedNotification($event));
        }

        $schedules = MobileFeedSchedule::query()
            ->where('is_active', true)
            ->whereTime('scheduled_time', $now->format('H:i:s'))
            ->get();

        foreach ($schedules as $schedule) {
            $days = $schedule->days_of_week ?? [];
            if (! empty($days) && ! in_array($weekday, $days, true)) {
                continue;
            }

            $feeder = Feeder::where('device_id', $schedule->device_id)->first();
            if ($feeder && ($feeder->is_sleeping || $feeder->isCurrentlyInNightWindow($now))) {
                continue;
            }

            $event = MobileFeedEvent::firstOrCreate(
                ['schedule_id' => $schedule->id, 'scheduled_for' => $slot],
                [
                    'user_id' => $schedule->user_id,
                    'device_id' => $schedule->device_id,
                    'portion_g' => $schedule->portion_g,
                    'result' => 'queued',
                    'source' => 'scheduled',
                    'command_id' => (string) Str::uuid(),
                ]
            );

            if (! $event->wasRecentlyCreated) {
                continue;
            }

            $status = FeederStatus::find($schedule->device_id);
            $isOnline = $status?->online
                && $status->last_seen_at?->greaterThan(now()->subSeconds(60));

            if (! $isOnline) {
                $event->update(['result' => 'failed']);
                $event->user?->notify(new ScheduledFeedNotification($event));
                continue;
            }

            $durationMs = $feeder
                ? $feeder->durationForGrams((float) $schedule->portion_g)
                : min(60_000, max(100, (int) round($schedule->portion_g * $fallbackRate)));

            try {
                $mqtt->publishFeed(
                    $schedule->device_id,
                    $event->command_id,
                    (float) $schedule->portion_g,
                    $durationMs,
                    $feeder?->passcodePlain()
                );
            } catch (\Throwable $exception) {
                $event->update(['result' => 'failed']);
                $event->user?->notify(new ScheduledFeedNotification($event));
                report($exception);
            }
        }

        return self::SUCCESS;
    }
}
