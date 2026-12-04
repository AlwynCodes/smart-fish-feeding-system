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
    protected $signature = 'sensors:simulate';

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

        $sensors = Sensor::where('status', 'active')
            ->where('is_simulated', true)
            ->get();

        if ($sensors->isEmpty()) {
            $this->warn('No active simulated sensors were found.');

            return self::SUCCESS;
        }

        foreach ($sensors as $sensor) {
            $value = $this->generateValue($sensor->sensor_type);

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

            // Evaluate the newly saved reading against pond thresholds.
            $alertService->evaluate($reading);

            $this->info(
                "{$sensor->sensor_code}: {$value} {$unit}"
            );
        }

        $this->info('Sensor simulation completed successfully.');

        return self::SUCCESS;
    }

    private function generateValue(string $sensorType): float
    {
        // Approximately 5% chance of generating an abnormal reading.
        $abnormal = random_int(1, 100) <= 5;

        if ($sensorType === 'dissolved_oxygen') {
            // Demonstration values: normal 4.5–7.5 mg/L.
            // Abnormal values: low oxygen 2.0–3.8 mg/L.
            $value = $abnormal
                ? random_int(2000, 3800)
                : random_int(4500, 7500);

            return $value / 1000;
        }

        if ($sensorType === 'water_temperature') {
            // Demonstration values: normal 26–31 °C.
            // Abnormal values: high temperature 33–35 °C.
            $value = $abnormal
                ? random_int(33000, 35000)
                : random_int(26000, 31000);

            return $value / 1000;
        }

        return 0.0;
    }
}
