<?php

namespace Tests\Feature;

use App\Models\FeedingRecord;
use App\Models\FeedingSchedule;
use App\Models\Pond;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\AuditLog;

class FeedingManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createFarmer(): User
    {
        return User::factory()->create([
            'role' => 'farmer',
            'is_active' => true,
        ]);
    }

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    private function createPond(User $farmer, string $name = 'Test Pond'): Pond
    {
        return Pond::create([
            'farmer_id' => $farmer->id,
            'pond_name' => $name,
            'location' => 'Test Location',
            'fish_species' => 'Tilapia',
            'size' => 100,
            'size_unit' => 'sqm',
            'stocking_capacity' => 500,
            'description' => 'Test fishpond',
            'status' => 'active',
        ]);
    }

    private function schedulePayload(Pond $pond): array
    {
        return [
            'pond_id' => $pond->id,
            'schedule_name' => 'Morning Feeding',
            'feed_type' => 'Commercial Pellets',
            'feed_amount_kg' => 2.5,
            'scheduled_time' => '08:00',
            'days_of_week' => ['Monday', 'Wednesday', 'Friday'],
            'notes' => 'Test feeding schedule',
        ];
    }

    private function recordPayload(Pond $pond, array $overrides = []): array
    {
        return array_merge([
            'pond_id' => $pond->id,
            'feeding_schedule_id' => null,
            'feed_type' => 'Commercial Pellets',
            'quantity_kg' => 2.5,
            'fed_at' => now()->format('Y-m-d H:i:s'),
            'feeding_method' => 'automatic',
            'notes' => 'Test feeding record',
        ], $overrides);
    }

    public function test_farmer_can_view_only_their_feeding_records_and_schedules(): void
    {
        $farmer = $this->createFarmer();
        $anotherFarmer = $this->createFarmer();

        $ownPond = $this->createPond($farmer, 'My Pond');
        $otherPond = $this->createPond($anotherFarmer, 'Other Pond');

        FeedingSchedule::create($this->schedulePayload($ownPond));
        FeedingSchedule::create($this->schedulePayload($otherPond));

        FeedingRecord::create([
            'pond_id' => $ownPond->id,
            'feed_type' => 'Own Feed',
            'quantity_kg' => 2,
            'fed_at' => now(),
            'feeding_method' => 'manual',
        ]);

        FeedingRecord::create([
            'pond_id' => $otherPond->id,
            'feed_type' => 'Other Feed',
            'quantity_kg' => 5,
            'fed_at' => now(),
            'feeding_method' => 'automatic',
        ]);

        $response = $this->actingAs($farmer)
            ->get(route('feeding.index'));

        $response->assertOk();

        $response->assertViewHas('ponds', function ($ponds) use ($ownPond) {
            return $ponds->count() === 1
                && $ponds->first()->id === $ownPond->id;
        });

        $response->assertViewHas('schedules', function ($schedules) use ($ownPond) {
            return $schedules->count() === 1
                && $schedules->first()->pond_id === $ownPond->id;
        });

        $response->assertViewHas('records', function ($records) use ($ownPond) {
            return $records->count() === 1
                && $records->first()->pond_id === $ownPond->id;
        });
    }

    public function test_farmer_can_create_a_feeding_schedule_for_their_own_pond(): void
    {
        $farmer = $this->createFarmer();
        $pond = $this->createPond($farmer);

        $response = $this->actingAs($farmer)
            ->post(route('feeding.schedules.store'), $this->schedulePayload($pond));

        $response->assertRedirect(route('feeding.index'));

        $this->assertDatabaseHas('feeding_schedules', [
            'pond_id' => $pond->id,
            'schedule_name' => 'Morning Feeding',
            'feed_type' => 'Commercial Pellets',
            'feed_amount_kg' => 2.5,
            'scheduled_time' => '08:00',
        ]);
    }

    public function test_farmer_cannot_create_a_schedule_for_another_farmers_pond(): void
    {
        $farmer = $this->createFarmer();
        $anotherFarmer = $this->createFarmer();

        $otherPond = $this->createPond($anotherFarmer);

        $response = $this->actingAs($farmer)
            ->post(route('feeding.schedules.store'), $this->schedulePayload($otherPond));

        $response->assertForbidden();

        $this->assertDatabaseMissing('feeding_schedules', [
            'pond_id' => $otherPond->id,
            'schedule_name' => 'Morning Feeding',
        ]);
    }

    public function test_farmer_cannot_edit_or_delete_another_farmers_schedule(): void
    {
        $farmer = $this->createFarmer();
        $anotherFarmer = $this->createFarmer();

        $otherPond = $this->createPond($anotherFarmer);
        $schedule = FeedingSchedule::create($this->schedulePayload($otherPond));

        $this->actingAs($farmer)
            ->get(route('feeding.schedules.edit', $schedule))
            ->assertForbidden();

        $this->actingAs($farmer)
            ->delete(route('feeding.schedules.destroy', $schedule))
            ->assertForbidden();

        $this->assertDatabaseHas('feeding_schedules', [
            'id' => $schedule->id,
        ]);
    }

    public function test_farmer_can_create_a_manual_or_automatic_feeding_record(): void
    {
        $farmer = $this->createFarmer();
        $pond = $this->createPond($farmer);

        foreach (['manual', 'automatic'] as $method) {
            $response = $this->actingAs($farmer)
                ->post(
                    route('feeding.records.store'),
                    $this->recordPayload($pond, [
                        'feeding_method' => $method,
                    ])
                );

            $response->assertRedirect(route('feeding.index'));

            $this->assertDatabaseHas('feeding_records', [
                'pond_id' => $pond->id,
                'feeding_method' => $method,
                'recorded_by' => $farmer->id,
            ]);
        }
    }

    public function test_farmer_cannot_attach_another_ponds_schedule_to_a_feeding_record(): void
    {
        $farmer = $this->createFarmer();
        $anotherFarmer = $this->createFarmer();

        $ownPond = $this->createPond($farmer, 'My Pond');
        $otherPond = $this->createPond($anotherFarmer, 'Other Pond');

        $otherSchedule = FeedingSchedule::create(
            $this->schedulePayload($otherPond)
        );

        $response = $this->actingAs($farmer)
            ->post(
                route('feeding.records.store'),
                $this->recordPayload($ownPond, [
                    'feeding_schedule_id' => $otherSchedule->id,
                ])
            );

        $response->assertStatus(422);

        $this->assertDatabaseMissing('feeding_records', [
            'pond_id' => $ownPond->id,
            'feeding_schedule_id' => $otherSchedule->id,
        ]);
    }

    public function test_farmer_feeding_report_only_contains_their_own_records(): void
    {
        $farmer = $this->createFarmer();
        $anotherFarmer = $this->createFarmer();

        $ownPond = $this->createPond($farmer, 'My Pond');
        $otherPond = $this->createPond($anotherFarmer, 'Other Pond');

        FeedingRecord::create([
            'pond_id' => $ownPond->id,
            'feed_type' => 'Own Feed',
            'quantity_kg' => 3,
            'fed_at' => now()->subDay(),
            'feeding_method' => 'automatic',
        ]);

        FeedingRecord::create([
            'pond_id' => $otherPond->id,
            'feed_type' => 'Other Feed',
            'quantity_kg' => 10,
            'fed_at' => now()->subDay(),
            'feeding_method' => 'manual',
        ]);

        $response = $this->actingAs($farmer)
            ->get(route('feeding.reports.index'));

        $response->assertOk();

        $response->assertViewHas('records', function ($records) use ($ownPond) {
            return $records->count() === 1
                && $records->first()->pond_id === $ownPond->id;
        });

        $response->assertViewHas('totalFeed', 3);
        $response->assertViewHas('totalRecords', 1);
        $response->assertViewHas('automaticFeed', 3);
        $response->assertViewHas('manualFeed', 0);
    }

    public function test_farmer_cannot_filter_feeding_report_by_another_farmers_pond(): void
    {
        $farmer = $this->createFarmer();
        $anotherFarmer = $this->createFarmer();

        $otherPond = $this->createPond($anotherFarmer);

        $response = $this->actingAs($farmer)
            ->get(route('feeding.reports.index', [
                'pond_id' => $otherPond->id,
            ]));

        $response->assertForbidden();
    }

    public function test_admin_can_create_a_feeding_schedule_for_another_farmers_pond(): void
    {
        $admin = $this->createAdmin();
        $farmer = $this->createFarmer();

        $pond = $this->createPond($farmer);

        $response = $this->actingAs($admin)
            ->post(route('feeding.schedules.store'), $this->schedulePayload($pond));

        $response->assertRedirect(route('feeding.index'));

        $this->assertDatabaseHas('feeding_schedules', [
            'pond_id' => $pond->id,
            'schedule_name' => 'Morning Feeding',
        ]);
    }


    public function test_creating_feeding_schedule_generates_audit_log(): void
    {
        $farmer = $this->createFarmer();
        $pond = $this->createPond($farmer);

        $this->actingAs($farmer)
            ->post(
                route('feeding.schedules.store'),
                $this->schedulePayload($pond)
            )
            ->assertRedirect(route('feeding.index'));

        $schedule = FeedingSchedule::where(
            'schedule_name',
            'Morning Feeding'
        )->firstOrFail();

        $auditLog = AuditLog::where('module', 'Feeding')
            ->where('action', 'created')
            ->where('subject_type', FeedingSchedule::class)
            ->where('subject_id', $schedule->id)
            ->first();

        $this->assertNotNull($auditLog);
        $this->assertEquals($farmer->id, $auditLog->user_id);
        $this->assertEquals(
            'Morning Feeding',
            $auditLog->new_values['schedule_name']
        );
    }

    public function test_updating_feeding_schedule_records_old_and_new_values(): void
    {
        $farmer = $this->createFarmer();
        $pond = $this->createPond($farmer);

        $schedule = FeedingSchedule::create(
            $this->schedulePayload($pond)
        );

        $response = $this->actingAs($farmer)
            ->put(
                route('feeding.schedules.update', $schedule),
                array_merge($this->schedulePayload($pond), [
                    'schedule_name' => 'Updated Morning Feeding',
                    'feed_amount_kg' => 4,
                    'is_active' => true,
                ])
            );

        $response->assertRedirect(route('feeding.index'));

        $auditLog = AuditLog::where('module', 'Feeding')
            ->where('action', 'updated')
            ->where('subject_type', FeedingSchedule::class)
            ->where('subject_id', $schedule->id)
            ->first();

        $this->assertNotNull($auditLog);

        $this->assertEquals(
            'Morning Feeding',
            $auditLog->old_values['schedule_name']
        );

        $this->assertEquals(
            'Updated Morning Feeding',
            $auditLog->new_values['schedule_name']
        );

        $this->assertEquals(
            2.5,
            (float) $auditLog->old_values['feed_amount_kg']
        );

        $this->assertEquals(
            4,
            (float) $auditLog->new_values['feed_amount_kg']
        );
    }

    public function test_deleting_feeding_schedule_generates_audit_log(): void
    {
        $farmer = $this->createFarmer();
        $pond = $this->createPond($farmer);

        $schedule = FeedingSchedule::create(
            $this->schedulePayload($pond)
        );

        $scheduleId = $schedule->id;

        $response = $this->actingAs($farmer)
            ->delete(
                route('feeding.schedules.destroy', $schedule)
            );

        $response->assertRedirect(route('feeding.index'));

        $this->assertDatabaseMissing('feeding_schedules', [
            'id' => $scheduleId,
        ]);

        $auditLog = AuditLog::where('module', 'Feeding')
            ->where('action', 'deleted')
            ->where('subject_type', FeedingSchedule::class)
            ->where('subject_id', $scheduleId)
            ->first();

        $this->assertNotNull($auditLog);
        $this->assertEquals($farmer->id, $auditLog->user_id);

        $this->assertEquals(
            'Morning Feeding',
            $auditLog->old_values['schedule_name']
        );
    }

    public function test_recording_feeding_activity_generates_audit_log(): void
    {
        $farmer = $this->createFarmer();
        $pond = $this->createPond($farmer);

        $response = $this->actingAs($farmer)
            ->post(
                route('feeding.records.store'),
                $this->recordPayload($pond, [
                    'feeding_method' => 'automatic',
                    'quantity_kg' => 3.5,
                ])
            );

        $response->assertRedirect(route('feeding.index'));

        $record = FeedingRecord::where('pond_id', $pond->id)
            ->where('feeding_method', 'automatic')
            ->firstOrFail();

        $auditLog = AuditLog::where('module', 'Feeding')
            ->where('action', 'created')
            ->where('subject_type', FeedingRecord::class)
            ->where('subject_id', $record->id)
            ->first();

        $this->assertNotNull($auditLog);
        $this->assertEquals($farmer->id, $auditLog->user_id);

        $this->assertEquals(
            'automatic',
            $auditLog->new_values['feeding_method']
        );

        $this->assertEquals(
            3.5,
            (float) $auditLog->new_values['quantity_kg']
        );

        $this->assertEquals(
            $farmer->id,
            $auditLog->new_values['recorded_by']
        );
    }

}
