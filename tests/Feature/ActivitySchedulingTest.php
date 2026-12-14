<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Lot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivitySchedulingTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;

    private Lot $lot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->staff = User::factory()->create();
        $this->actingAs($this->staff);
        $this->lot = Lot::create([
            'lot_tag' => 'LOT-1',
            'lot_name' => 'North Field',
            'tree_count' => 10,
            'description' => null,
            'coordinates' => [
                ['lat' => 15.0, 'lng' => 120.0],
                ['lat' => 15.1, 'lng' => 120.0],
                ['lat' => 15.0, 'lng' => 120.1],
            ],
            'status' => 'Active',
        ]);
    }

    public function test_activities_entry_route_opens_the_calendar(): void
    {
        $this->get(route('activities.home'))
            ->assertRedirect(route('activities.calendar'));
    }

    public function test_it_schedules_a_staff_activity_with_a_time_window(): void
    {
        $response = $this->post(route('activities.store'), $this->scheduleData());

        $response->assertRedirect(route('activities.calendar', [
            'month' => today()->addDay()->format('Y-m'),
            'status' => 'Scheduled',
        ]));
        $this->assertDatabaseHas('activities', [
            'lot_id' => $this->lot->id,
            'assigned_to' => $this->staff->id,
            'scheduled_date' => today()->addDay()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'status' => 'Scheduled',
        ]);
    }

    public function test_it_rejects_overlapping_activities_for_the_same_staff_member(): void
    {
        $this->createActivity('09:00', '10:00');

        $response = $this->post(route('activities.store'), $this->scheduleData([
            'start_time' => '09:30',
            'end_time' => '10:30',
        ]));

        $response->assertSessionHasErrors('assigned_to');
        $this->assertDatabaseCount('activities', 1);
    }

    public function test_it_allows_adjacent_activities_for_the_same_staff_member(): void
    {
        $this->createActivity('09:00', '10:00');

        $response = $this->post(route('activities.store'), $this->scheduleData([
            'start_time' => '10:00',
            'end_time' => '11:00',
        ]));

        $response->assertRedirect(route('activities.calendar', [
            'month' => today()->addDay()->format('Y-m'),
            'status' => 'Scheduled',
        ]));
        $this->assertDatabaseCount('activities', 2);
    }

    public function test_it_rejects_rescheduling_an_activity_into_a_staff_conflict(): void
    {
        $this->createActivity('09:00', '10:00');
        $otherStaff = User::factory()->create();
        $activity = Activity::create([
            ...$this->scheduleData([
                'start_time' => '09:30',
                'end_time' => '10:30',
                'assigned_to' => $otherStaff->id,
            ]),
            'status' => 'Scheduled',
            'created_by' => $this->staff->id,
        ]);

        $response = $this->put(route('activities.update', $activity), [
            ...$this->scheduleData([
                'start_time' => '09:30',
                'end_time' => '10:30',
            ]),
            'updated_at' => $activity->updated_at->toISOString(),
        ]);

        $response->assertSessionHasErrors('assigned_to');
        $this->assertDatabaseHas('activities', [
            'id' => $activity->id,
            'assigned_to' => $otherStaff->id,
        ]);
    }

    public function test_it_only_assigns_active_staff_accounts(): void
    {
        $inactiveStaff = User::factory()->create(['status' => 'Inactive']);

        $response = $this->post(route('activities.store'), $this->scheduleData([
            'assigned_to' => $inactiveStaff->id,
        ]));

        $response->assertSessionHasErrors('assigned_to');
        $this->assertDatabaseCount('activities', 0);
    }

    public function test_schedule_forms_render_staff_and_time_fields(): void
    {
        $this->get(route('activities.create'))
            ->assertOk()
            ->assertSee('Assign to Staff')
            ->assertSee('Start Time')
            ->assertSee('End Time');

        $activity = $this->createActivity('09:00', '10:00');

        $this->get(route('activities.edit', $activity))
            ->assertOk()
            ->assertSee('Assign to Staff')
            ->assertSee('09:00');

        $this->get(route('activities.show', $activity))
            ->assertOk()
            ->assertSee($this->staff->username)
            ->assertSee('09:00 - 10:00');
    }

    public function test_calendar_displays_activities_for_the_selected_month(): void
    {
        $activity = Activity::create([
            ...$this->scheduleData([
                'scheduled_date' => today()->startOfMonth()->addDays(14)->toDateString(),
            ]),
            'status' => 'Scheduled',
            'created_by' => $this->staff->id,
        ]);

        $this->get(route('activities.calendar', [
            'month' => today()->format('Y-m'),
        ]))
            ->assertOk()
            ->assertSee('activity-calendar-grid')
            ->assertSee($activity->title)
            ->assertSee('LOT-1')
            ->assertSee($this->staff->username);

        $this->get(route('activities.calendar', [
            'month' => today()->format('Y-m'),
            'status' => 'Cancelled',
        ]))
            ->assertOk()
            ->assertDontSee($activity->title);
    }

    public function test_calendar_shows_the_month_grid_when_there_are_no_activities(): void
    {
        $this->get(route('activities.calendar', [
            'month' => today()->format('Y-m'),
        ]))
            ->assertOk()
            ->assertSee('activity-calendar-grid')
            ->assertSee('Mon')
            ->assertSee('Sun');
    }

    private function scheduleData(array $overrides = []): array
    {
        return array_merge([
            'lot_id' => $this->lot->id,
            'activity_type' => 'Irrigation',
            'title' => 'Morning irrigation',
            'description' => null,
            'scheduled_date' => today()->addDay()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'assigned_to' => $this->staff->id,
        ], $overrides);
    }

    private function createActivity(string $startTime, string $endTime): Activity
    {
        return Activity::create([
            ...$this->scheduleData([
                'start_time' => $startTime,
                'end_time' => $endTime,
            ]),
            'status' => 'Scheduled',
            'created_by' => $this->staff->id,
        ]);
    }
}
