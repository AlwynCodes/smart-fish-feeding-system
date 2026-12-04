<?php

namespace App\Console\Commands;

use App\Models\FeedingSchedule;
use App\Models\FeedingExecution;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

class ProcessFeedingSchedules extends Command
{
    protected $signature = 'feedsense:process-feeding-schedules';

    protected $description = 'Detect due feeding schedules and create pending executions';

    public function handle(): int
    {
        $now = Carbon::now('Asia/Manila');

        $today = $now->format('l');
        $scheduledTime = $now->format('H:i');

        $schedules = FeedingSchedule::with('pond')
            ->where('is_active', true)
            ->whereTime('scheduled_time', $scheduledTime)
            ->get();

        $createdCount = 0;

        foreach ($schedules as $schedule) {

            if (!$schedule->pond || $schedule->pond->status !== 'active') {
                continue;
            }

            $days = $schedule->days_of_week;

            // Empty or null days means the schedule runs every day.
            if (!empty($days) && !in_array($today, $days, true)) {
                continue;
            }

            $scheduledFor = $now->copy()->startOfMinute();

            try {
                $execution = FeedingExecution::firstOrCreate(
                    [
                        'feeding_schedule_id' => $schedule->id,
                        'scheduled_for' => $scheduledFor,
                    ],
                    [
                        'pond_id' => $schedule->pond_id,
                        'status' => 'pending',
                        'quantity_kg' => $schedule->feed_amount_kg,
                    ]
                );

                if ($execution->wasRecentlyCreated) {
                    $createdCount++;

                    Log::info('FeedSense pending feeding execution created.', [
                        'execution_id' => $execution->id,
                        'schedule_id' => $schedule->id,
                        'pond_id' => $schedule->pond_id,
                        'scheduled_for' => $scheduledFor->toDateTimeString(),
                    ]);
                }
            } catch (\Illuminate\Database\QueryException $exception) {
                // A concurrent scheduler may have already created this execution.
                Log::warning('Feeding execution creation encountered a database error.', [
                    'schedule_id' => $schedule->id,
                    'error' => $exception->getMessage(),
                ]);

                continue;
            }
        }

        $this->info("Created {$createdCount} pending feeding execution(s).");

        return self::SUCCESS;
    }
}
