<?php

namespace Tests\Feature;

use App\Models\Alert;
use App\Models\Pond;
use App\Models\PondThreshold;
use App\Models\Sensor;
use App\Models\SensorReading;
use App\Models\User;
use App\Services\AlertService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AlertServiceTest extends TestCase
{
    use RefreshDatabase;

    private User $farmer;
    private Pond $pond;
    private Sensor $sensor;
    private PondThreshold $threshold;
    private AlertService $alertService;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();

        $this->farmer = User::create([
            'name' => 'Test Farmer',
            'email' => 'farmer-test@example.com',
            'password' => 'password',
            'role' => 'farmer',
            'is_active' => true,
        ]);

        $this->pond = Pond::create([
            'farmer_id' => $this->farmer->id,
            'pond_name' => 'Test Pond',
            'location' => 'Test Location',
            'fish_species' => 'Tilapia',
            'status' => 'active',
        ]);

        $this->sensor = Sensor::create([
            'pond_id' => $this->pond->id,
            'sensor_code' => 'TEST_POND_DO',
            'sensor_type' => 'dissolved_oxygen',
            'status' => 'active',
            'is_simulated' => true,
        ]);

        $this->threshold = PondThreshold::create([
            'pond_id' => $this->pond->id,
            'sensor_type' => 'dissolved_oxygen',
            'warning_min' => 5.00,
            'critical_min' => 3.00,
            'is_active' => true,
        ]);

        $this->alertService = app(AlertService::class);
    }

    private function createReading(
        float $value,
        int $secondsAfter = 0
    ): SensorReading {
        return SensorReading::create([
            'sensor_id' => $this->sensor->id,
            'pond_id' => $this->pond->id,
            'value' => $value,
            'unit' => 'mg/L',
            'measured_at' => now()->addSeconds($secondsAfter),
        ]);
    }

    public function test_it_creates_a_warning_alert(): void
    {
        $reading = $this->createReading(4.50);

        $this->alertService->evaluate($reading);

        $this->assertDatabaseHas('alerts', [
            'pond_id' => $this->pond->id,
            'sensor_id' => $this->sensor->id,
            'severity' => 'warning',
            'status' => 'active',
            'triggered_value' => 4.50,
            'threshold_value' => 5.00,
        ]);
    }

    public function test_it_creates_a_critical_alert(): void
    {
        $reading = $this->createReading(2.50);

        $this->alertService->evaluate($reading);

        $this->assertDatabaseHas('alerts', [
            'pond_id' => $this->pond->id,
            'sensor_id' => $this->sensor->id,
            'severity' => 'critical',
            'status' => 'active',
            'triggered_value' => 2.50,
            'threshold_value' => 3.00,
        ]);
    }

    public function test_it_escalates_warning_to_critical(): void
    {
        $warningReading = $this->createReading(4.50);

        $this->alertService->evaluate($warningReading);

        $alert = Alert::where('sensor_id', $this->sensor->id)
            ->firstOrFail();

        $alert->update([
            'status' => 'acknowledged',
            'acknowledged_by' => $this->farmer->id,
            'acknowledged_at' => now(),
        ]);

        $criticalReading = $this->createReading(2.50, 1);

        $this->alertService->evaluate($criticalReading);

        $alert->refresh();

        $this->assertSame('critical', $alert->severity);
        $this->assertSame('active', $alert->status);
        $this->assertNull($alert->acknowledged_by);
        $this->assertNull($alert->acknowledged_at);
    }

    public function test_alert_resolves_only_after_five_consecutive_healthy_readings(): void
    {
        $abnormalReading = $this->createReading(4.50);

        $this->alertService->evaluate($abnormalReading);

        $alert = Alert::where('sensor_id', $this->sensor->id)
            ->firstOrFail();

        $this->assertSame('active', $alert->status);

        // First four healthy readings must not resolve the alert.
        for ($i = 1; $i <= 4; $i++) {
            $healthyReading = $this->createReading(6.00, $i);

            $this->alertService->evaluate($healthyReading);

            $alert->refresh();

            $this->assertSame(
                'active',
                $alert->status,
                "Alert should remain active after {$i} healthy reading(s)."
            );
        }

        // Fifth consecutive healthy reading resolves the alert.
        $healthyReadingFive = $this->createReading(6.00, 5);

        $this->alertService->evaluate($healthyReadingFive);

        $alert->refresh();

        $this->assertSame('resolved', $alert->status);
        $this->assertNotNull($alert->resolved_at);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'auto_resolved',
            'module' => 'Alerts',
            'subject_type' => Alert::class,
            'subject_id' => $alert->id,
        ]);
    }

    private function createTemperatureSensorAndThreshold(): Sensor
    {
        $sensor = Sensor::create([
            'pond_id' => $this->pond->id,
            'sensor_code' => 'TEST_POND_TEMP',
            'sensor_type' => 'water_temperature',
            'status' => 'active',
            'is_simulated' => true,
        ]);

        PondThreshold::create([
            'pond_id' => $this->pond->id,
            'sensor_type' => 'water_temperature',
            'warning_min' => 24.00,
            'warning_max' => 32.00,
            'critical_min' => 20.00,
            'critical_max' => 35.00,
            'is_active' => true,
        ]);

        return $sensor;
    }

    private function createTemperatureReading(
        Sensor $sensor,
        float $value,
        int $secondsAfter = 0
    ): SensorReading {
        return SensorReading::create([
            'sensor_id' => $sensor->id,
            'pond_id' => $this->pond->id,
            'value' => $value,
            'unit' => '°C',
            'measured_at' => now()->addSeconds($secondsAfter),
        ]);
    }

    public function test_it_creates_a_temperature_warning_alert(): void
    {
        $sensor = $this->createTemperatureSensorAndThreshold();

        $reading = $this->createTemperatureReading($sensor, 34.00);

        $this->alertService->evaluate($reading);

        $this->assertDatabaseHas('alerts', [
            'sensor_id' => $sensor->id,
            'sensor_type' => 'water_temperature',
            'severity' => 'warning',
            'status' => 'active',
            'triggered_value' => 34.00,
            'threshold_value' => 32.00,
        ]);
    }

    public function test_it_creates_a_critical_temperature_alert(): void
    {
        $sensor = $this->createTemperatureSensorAndThreshold();

        $reading = $this->createTemperatureReading($sensor, 36.00);

        $this->alertService->evaluate($reading);

        $this->assertDatabaseHas('alerts', [
            'sensor_id' => $sensor->id,
            'sensor_type' => 'water_temperature',
            'severity' => 'critical',
            'status' => 'active',
            'triggered_value' => 36.00,
            'threshold_value' => 35.00,
        ]);
    }

    public function test_temperature_alert_resolves_only_after_five_consecutive_healthy_readings(): void
    {
        $sensor = $this->createTemperatureSensorAndThreshold();

        $abnormalReading = $this->createTemperatureReading(
            $sensor,
            34.00
        );

        $this->alertService->evaluate($abnormalReading);

        $alert = Alert::where('sensor_id', $sensor->id)
            ->firstOrFail();

        $this->assertSame('active', $alert->status);

        // First four healthy readings must not resolve the alert.
        for ($i = 1; $i <= 4; $i++) {
            $healthyReading = $this->createTemperatureReading(
                $sensor,
                28.00,
                $i
            );

            $this->alertService->evaluate($healthyReading);

            $alert->refresh();

            $this->assertSame(
                'active',
                $alert->status,
                "Temperature alert should remain active after {$i} healthy reading(s)."
            );
        }

        // Fifth healthy reading resolves the alert.
        $healthyReadingFive = $this->createTemperatureReading(
            $sensor,
            28.00,
            5
        );

        $this->alertService->evaluate($healthyReadingFive);

        $alert->refresh();

        $this->assertSame('resolved', $alert->status);
        $this->assertNotNull($alert->resolved_at);
    }
}
