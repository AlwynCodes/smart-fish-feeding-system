<?php

namespace Tests\Feature;

use App\Models\Pond;
use App\Models\PondThreshold;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PondThresholdAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $farmer;
    private User $otherFarmer;
    private User $admin;

    private Pond $farmerPond;
    private Pond $otherFarmerPond;

    protected function setUp(): void
    {
        parent::setUp();

        $this->farmer = $this->createUser(
            'Farmer One',
            'farmer1@example.com',
            'farmer'
        );

        $this->otherFarmer = $this->createUser(
            'Farmer Two',
            'farmer2@example.com',
            'farmer'
        );

        $this->admin = $this->createUser(
            'Admin User',
            'admin@example.com',
            'admin'
        );

        $this->farmerPond = $this->createPond(
            $this->farmer,
            'Farmer One Pond'
        );

        $this->otherFarmerPond = $this->createPond(
            $this->otherFarmer,
            'Farmer Two Pond'
        );
    }

    private function createUser(
        string $name,
        string $email,
        string $role
    ): User {
        return User::create([
            'name' => $name,
            'email' => $email,
            'password' => 'password',
            'role' => $role,
            'is_active' => true,
        ]);
    }

    private function createPond(
        User $farmer,
        string $name
    ): Pond {
        return Pond::create([
            'farmer_id' => $farmer->id,
            'pond_name' => $name,
            'location' => 'Test Location',
            'fish_species' => 'Tilapia',
            'status' => 'active',
        ]);
    }

    private function validTemperatureData(): array
    {
        return [
            'sensor_type' => 'water_temperature',
            'warning_min' => 24,
            'warning_max' => 32,
            'critical_min' => 20,
            'critical_max' => 35,
            'is_active' => true,
        ];
    }

    public function test_farmer_can_only_view_their_own_pond_thresholds(): void
    {
        $this->actingAs($this->farmer);

        $response = $this->get(route('thresholds.index'));

        $response->assertOk();

        $response->assertViewHas('ponds', function ($ponds) {
            return $ponds->contains('id', $this->farmerPond->id)
                && !$ponds->contains('id', $this->otherFarmerPond->id);
        });
    }

    public function test_farmer_cannot_edit_another_farmers_thresholds(): void
    {
        $this->actingAs($this->farmer);

        $response = $this->get(route('thresholds.edit', [
            'pond' => $this->otherFarmerPond->id,
            'sensorType' => 'water_temperature',
        ]));

        $response->assertForbidden();
    }

    public function test_farmer_can_update_their_own_thresholds(): void
    {
        $this->actingAs($this->farmer);

        $response = $this->put(
            route('thresholds.update', $this->farmerPond),
            $this->validTemperatureData()
        );

        $response->assertRedirect(route('thresholds.index'));

        $this->assertDatabaseHas('pond_thresholds', [
            'pond_id' => $this->farmerPond->id,
            'sensor_type' => 'water_temperature',
            'warning_min' => 24,
            'warning_max' => 32,
            'critical_min' => 20,
            'critical_max' => 35,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'created',
            'module' => 'Thresholds',
        ]);
    }

    public function test_admin_can_manage_another_farmers_thresholds(): void
    {
        $this->actingAs($this->admin);

        $response = $this->put(
            route('thresholds.update', $this->otherFarmerPond),
            $this->validTemperatureData()
        );

        $response->assertRedirect(route('thresholds.index'));

        $this->assertDatabaseHas('pond_thresholds', [
            'pond_id' => $this->otherFarmerPond->id,
            'sensor_type' => 'water_temperature',
            'warning_min' => 24,
            'warning_max' => 32,
            'is_active' => true,
        ]);
    }

    public function test_invalid_threshold_ranges_are_rejected(): void
    {
        $this->actingAs($this->farmer);

        $data = $this->validTemperatureData();

        $data['warning_min'] = 34;
        $data['warning_max'] = 32;

        $response = $this->put(
            route('thresholds.update', $this->farmerPond),
            $data
        );

        $response->assertSessionHasErrors('warning_max');

        $this->assertDatabaseMissing('pond_thresholds', [
            'pond_id' => $this->farmerPond->id,
            'sensor_type' => 'water_temperature',
        ]);
    }
}
