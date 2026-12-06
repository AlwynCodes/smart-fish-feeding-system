<?php

namespace App\Console\Commands;

use App\Models\Pond;
use App\Models\PondThreshold;
use Illuminate\Console\Command;

class AssignDefaultPondThresholds extends Command
{
    protected $signature = 'app:assign-default-pond-thresholds';

    protected $description = 'Automatically assign default sensor thresholds to existing ponds';

    public function handle(): int
    {
        $created = 0;
        $existing = 0;

        $defaultThresholds = [
            [
                'sensor_type' => 'dissolved_oxygen',
                'warning_min' => 5,
                'warning_max' => null,
                'critical_min' => 3,
                'critical_max' => null,
                'is_active' => true,
            ],
            [
                'sensor_type' => 'water_temperature',
                'warning_min' => 24,
                'warning_max' => 32,
                'critical_min' => 20,
                'critical_max' => 35,
                'is_active' => true,
            ],
        ];

        Pond::query()
            ->select('id')
            ->chunkById(100, function ($ponds) use (
                $defaultThresholds,
                &$created,
                &$existing
            ) {
                foreach ($ponds as $pond) {
                    foreach ($defaultThresholds as $threshold) {
                        $record = PondThreshold::firstOrCreate(
                            [
                                'pond_id' => $pond->id,
                                'sensor_type' => $threshold['sensor_type'],
                            ],
                            $threshold
                        );

                        if ($record->wasRecentlyCreated) {
                            $created++;
                        } else {
                            $existing++;
                        }
                    }
                }
            });

        $this->info('Default threshold assignment completed!');
        $this->info("Threshold records created: {$created}");
        $this->info("Existing threshold records preserved: {$existing}");

        return self::SUCCESS;
    }
}
