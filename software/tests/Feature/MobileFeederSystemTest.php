<?php

namespace Tests\Feature;

use App\Models\Feeder;
use App\Models\User;
use App\Services\FeedSenseMqtt;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class MobileFeederSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_farmer_dashboard_renders_without_removed_messaging_routes(): void
    {
        $farmer = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);

        $this->actingAs($farmer)
            ->get(route('farmer.dashboard'))
            ->assertOk();
    }

    public function test_default_seeder_creates_default_farmer_and_pairs_default_feeder(): void
    {
        $this->seed(UserSeeder::class);

        $farmer = User::where('email', 'farmer@feedsense.test')->first();
        $this->assertNotNull($farmer);

        $feeder = Feeder::where('device_id', 'pond-feeder-01')->first();
        $this->assertNotNull($feeder);
        $this->assertEqualsWithDelta(28.22, $feeder->milliseconds_per_gram, 0.01);
        $this->assertTrue($feeder->verifyPasscode('123456'));
        $this->assertTrue($farmer->feeders()->where('feeders.id', $feeder->id)->exists());
    }

    public function test_unpaired_user_must_match_feeder_passcode_to_pair_and_feed(): void
    {
        $feeder = Feeder::ensureDefaultFeeder();
        $user = User::factory()->create();

        // Cannot feed before pairing
        $this->actingAs($user)
            ->postJson('/mobile/feed-events', ['portion_g' => 35])
            ->assertStatus(403);

        // Wrong passcode fails
        $this->actingAs($user)
            ->postJson('/mobile/feeders/pair', [
                'device_id' => 'pond-feeder-01',
                'passcode' => 'wrong999',
            ])
            ->assertStatus(422);

        // Matching passcode pairs and sets active feeder
        $this->actingAs($user)
            ->postJson('/mobile/feeders/pair', [
                'device_id' => 'pond-feeder-01',
                'passcode' => '123456',
                'nickname' => 'North Tilapia Pond',
            ])
            ->assertOk()
            ->assertJsonPath('feeder.device_id', 'pond-feeder-01')
            ->assertJsonPath('feeder.nickname', 'North Tilapia Pond');

        // Feed with custom portion (e.g., 37 g -> round(37 * 28.22) = 1044 ms)
        $mqtt = Mockery::mock(FeedSenseMqtt::class);
        $mqtt->shouldReceive('publishFeed')
            ->once()
            ->withArgs(function (string $deviceId, string $cmdId, float $grams, int $durationMs, ?string $pass) {
                return $deviceId === 'pond-feeder-01'
                    && $grams === 37.0
                    && $durationMs === 1044
                    && $pass === '123456';
            });
        $this->app->instance(FeedSenseMqtt::class, $mqtt);

        $this->actingAs($user->fresh())
            ->postJson('/mobile/feed-events', ['portion_g' => 37])
            ->assertStatus(202);

        $this->assertEqualsWithDelta(37.0, $user->fresh()->preferred_portion_g, 0.01);
        $this->assertEquals($feeder->id, $user->fresh()->active_feeder_id);
    }

    public function test_calibration_sleep_mode_passcode_and_account_updates(): void
    {
        $this->seed(UserSeeder::class);
        $farmer = User::where('email', 'farmer@feedsense.test')->firstOrFail();
        $feeder = Feeder::where('device_id', 'pond-feeder-01')->firstOrFail();

        $mqtt = Mockery::mock(FeedSenseMqtt::class);
        $mqtt->shouldReceive('publishControl')->atLeast()->once();
        $this->app->instance(FeedSenseMqtt::class, $mqtt);

        // 1. Calibration wizard calculation (1600 ms / 56.7 g = 28.22 ms/g; test new 1000 ms / 25 g = 40.00 ms/g)
        $this->actingAs($farmer)
            ->postJson("/mobile/feeders/{$feeder->id}/calibrate", [
                'test_duration_ms' => 1000,
                'actual_grams' => 25,
            ])
            ->assertOk()
            ->assertJsonPath('milliseconds_per_gram', 40);

        // 2. Enable Eco Sleep & verify feeding is blocked while sleeping
        $this->actingAs($farmer)
            ->postJson("/mobile/feeders/{$feeder->id}/sleep", [
                'is_sleeping' => true,
                'night_sleep_enabled' => true,
                'night_sleep_start' => '20:00',
                'night_sleep_end' => '05:30',
            ])
            ->assertOk()
            ->assertJsonPath('feeder.is_sleeping', true)
            ->assertJsonPath('feeder.night_sleep_enabled', true);

        $this->actingAs($farmer)
            ->postJson('/mobile/feed-events', ['portion_g' => 20])
            ->assertStatus(409);

        // Wake back up
        $this->actingAs($farmer)
            ->postJson("/mobile/feeders/{$feeder->id}/sleep", [
                'is_sleeping' => false,
            ])
            ->assertOk()
            ->assertJsonPath('feeder.is_sleeping', false);

        // 3. Change feeder passcode and verify new user must match the new passcode
        $this->actingAs($farmer)
            ->postJson("/mobile/feeders/{$feeder->id}/passcode", [
                'current_passcode' => '123456',
                'new_passcode' => 'pond2026',
                'new_passcode_confirmation' => 'pond2026',
            ])
            ->assertOk();

        $secondUser = User::factory()->create();
        $this->actingAs($secondUser)
            ->postJson('/mobile/feeders/pair', [
                'device_id' => 'pond-feeder-01',
                'passcode' => '123456',
            ])
            ->assertStatus(422);

        $this->actingAs($secondUser)
            ->postJson('/mobile/feeders/pair', [
                'device_id' => 'pond-feeder-01',
                'passcode' => 'pond2026',
            ])
            ->assertOk();

        // 4. Update account login credentials
        $this->actingAs($farmer)
            ->patchJson('/mobile/account', [
                'name' => 'Juan Dela Cruz',
                'email' => 'juan@feedsense.test',
                'current_password' => 'Farmer@12345',
                'new_password' => 'NewSecret@123',
                'new_password_confirmation' => 'NewSecret@123',
            ])
            ->assertOk()
            ->assertJsonPath('account.email', 'juan@feedsense.test');
    }
}
