<?php

namespace Tests\Feature;

use App\Models\Alert;
use App\Models\Pond;
use App\Models\Sensor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlertAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $farmer;
    private User $otherFarmer;
    private User $admin;

    private Pond $farmerPond;
    private Pond $otherFarmerPond;

    private Alert $farmerAlert;
    private Alert $otherFarmerAlert;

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
            'FARMER_ONE_PRIVATE_POND'
        );

        $this->otherFarmerPond = $this->createPond(
            $this->otherFarmer,
            'FARMER_TWO_PRIVATE_POND'
        );

        $this->farmerAlert = $this->createAlert(
            $this->farmerPond,
            'FARMER_ONE_PRIVATE_ALERT'
        );

        $this->otherFarmerAlert = $this->createAlert(
            $this->otherFarmerPond,
            'FARMER_TWO_PRIVATE_ALERT'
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

    private function createAlert(
        Pond $pond,
        string $title
    ): Alert {
        $sensor = Sensor::create([
            'pond_id' => $pond->id,
            'sensor_code' => 'TEST_SENSOR_' . $pond->id,
            'sensor_type' => 'dissolved_oxygen',
            'status' => 'active',
            'is_simulated' => true,
        ]);

        return Alert::create([
            'pond_id' => $pond->id,
            'sensor_id' => $sensor->id,
            'sensor_type' => 'dissolved_oxygen',
            'severity' => 'warning',
            'title' => $title,
            'message' => 'Test alert message.',
            'triggered_value' => 4.50,
            'threshold_value' => 5.00,
            'status' => 'active',
        ]);
    }

    public function test_farmer_can_only_view_their_own_alerts(): void
    {
        $this->actingAs($this->farmer);

        $response = $this->get(route('alerts.index'));

        $response->assertOk();

        $response->assertViewHas('alerts', function ($alerts) {
            return $alerts->contains('id', $this->farmerAlert->id)
                && !$alerts->contains('id', $this->otherFarmerAlert->id);
        });
    }

    public function test_farmer_cannot_view_another_farmers_alert_details(): void
    {
        $this->actingAs($this->farmer);

        $response = $this->get(
            route('alerts.show', $this->otherFarmerAlert)
        );

        $response->assertForbidden();
    }

    public function test_farmer_can_acknowledge_their_own_alert(): void
    {
        $this->actingAs($this->farmer);

        $response = $this->post(
            route('alerts.acknowledge', $this->farmerAlert)
        );

        $response->assertRedirect(route('alerts.index'));

        $this->assertDatabaseHas('alerts', [
            'id' => $this->farmerAlert->id,
            'status' => 'acknowledged',
            'acknowledged_by' => $this->farmer->id,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'acknowledged',
            'module' => 'Alerts',
            'subject_id' => $this->farmerAlert->id,
        ]);
    }

    public function test_farmer_cannot_resolve_alerts(): void
    {
        $this->actingAs($this->farmer);

        $response = $this->post(
            route('alerts.resolve', $this->farmerAlert)
        );

        $response->assertForbidden();

        $this->assertDatabaseHas('alerts', [
            'id' => $this->farmerAlert->id,
            'status' => 'active',
        ]);
    }

    public function test_admin_can_resolve_alerts(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post(
            route('alerts.resolve', $this->farmerAlert)
        );

        $response->assertRedirect(route('alerts.index'));

        $this->assertDatabaseHas('alerts', [
            'id' => $this->farmerAlert->id,
            'status' => 'resolved',
            'resolved_by' => $this->admin->id,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'resolved',
            'module' => 'Alerts',
            'subject_id' => $this->farmerAlert->id,
        ]);
    }
}
