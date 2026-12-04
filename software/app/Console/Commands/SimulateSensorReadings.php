<?php

namespace App\Console\Commands;

use App\Models\Sensor;
use App\Models\SensorReading;
use App\Models\SystemSetting;
use App\Services\AlertService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SimulateSensorReadings extends Command
{
    protected $signature = 'sensors:simulate
                            {--pond= : Only simulate readings for a specific pond}
                            {--scenario=random : Reading scenario: random, normal, warning, or critical}';

    protected $description = 'Generate simulated readings for active FeedSense sensors';

    public function handle(AlertService $alertService): int
    {
        // Check whether sensor simulation is enabled.
        $simulationEnabled = SystemSetting::getValue(
            'sensor_simulation_enabled',
            '1'
        );

        if ($simulationEnabled !== '1') {
            $this->warn('Sensor simulation is currently disabled in System Settings.');

            return self::SUCCESS;
        }

        // Validate scenario.
        $scenario = strtolower($this->option('scenario'));

        if (!in_array($scenario, ['random', 'normal', 'warning', 'critical'], true)) {
            $this->error('Invalid scenario. Use: random, normal, warning, or critical.');

            return self::FAILURE;
        }

        // Get active simulated sensors.
        $sensorsQuery = Sensor::query()
            ->where('sensors.status', 'active')
            ->where('sensors.is_simulated', true);

        // Filter by pond name when specified.
        $pondName = $this->option('pond');

        if ($pondName) {
            $sensorsQuery
                ->join('ponds', 'ponds.id', '=', 'sensors.pond_id')
                ->where('ponds.pond_name', $pondName)
                ->select('sensors.*');
        }

        $sensors = $sensorsQuery->get();

        if ($sensors->isEmpty()) {
            $this->warn(
                $pondName
                    ? "No active simulated sensors found for pond: {$pondName}."
                    : 'No active simulated sensors were found.'
            );

            return self::SUCCESS;
        }

        $this->info('Starting FeedSense sensor simulation...');
        $this->info('Scenario: ' . ucfirst($scenario));

        if ($pondName) {
            $this->info("Target pond: {$pondName}");
        }

        $this->newLine();

        foreach ($sensors as $sensor) {
            $value = $this->generateValue(
                $sensor->sensor_type,
                $scenario
            );

            $unit = match ($sensor->sensor_type) {
                'dissolved_oxygen' => 'mg/L',
                'water_temperature' => '°C',
                default => null,
            };

            if ($unit === null) {
                $this->warn("Unknown sensor type: {$sensor->sensor_type}");
                continue;
            }

            $reading = DB::transaction(function () use ($sensor, $value, $unit) {
                $reading = SensorReading::create([
                    'sensor_id' => $sensor->id,
                    'pond_id' => $sensor->pond_id,
                    'value' => $value,
                    'unit' => $unit,
                    'measured_at' => now(),
                ]);

                $sensor->update([
                    'last_reading_at' => now(),
                ]);

                return $reading;
            });

            // Evaluate the saved reading against pond thresholds.
            $alertService->evaluate($reading);

            $this->info(
                "{$sensor->sensor_code}: {$value} {$unit}"
            );
        }

        $this->newLine();
        $this->info('Sensor simulation completed successfully.');

        return self::SUCCESS;
    }

    private function generateValue(
        string $sensorType,
        string $scenario
    ): float {
        // Random mode: 80% normal, 10% warning, 10% critical.
        if ($scenario === 'random') {
            $chance = random_int(1, 100);

            $scenario = match (true) {
                $chance <= 80 => 'normal',
                $chance <= 90 => 'warning',
                default => 'critical',
            };
        }

        if ($sensorType === 'dissolved_oxygen') {
            return match ($scenario) {
                'normal' => random_int(550, 750) / 100,
                'warning' => random_int(350, 490) / 100,
                'critical' => random_int(150, 290) / 100,
                default => 6.00,
            };
        }

        if ($sensorType === 'water_temperature') {
            return match ($scenario) {
                'normal' => random_int(260, 310) / 10,
                'warning' => random_int(321, 350) / 10,
                'critical' => random_int(351, 380) / 10,
                default => 28.00,
            };
        }

        return 0.0;
    }
}
