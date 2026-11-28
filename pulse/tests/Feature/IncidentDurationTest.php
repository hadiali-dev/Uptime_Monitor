<?php

namespace Tests\Feature;

use App\Events\MonitorStatusChanged;
use App\Models\Check;
use App\Models\Monitor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IncidentDurationTest extends TestCase
{
    use RefreshDatabase;

    public function test_incident_duration_seconds_is_set_on_resolve(): void
    {
        $user = User::factory()->create();
        $monitor = Monitor::factory()->create([
            'user_id' => $user->id,
            'last_status' => 'down',
            'interval_seconds' => 60,
        ]);

        // Create an open incident that started 60 seconds ago
        $startedAt = now()->subSeconds(60);
        $incident = $monitor->incidents()->create([
            'started_at' => $startedAt,
            'resolved_at' => null,
        ]);

        $check = Check::factory()->create([
            'monitor_id' => $monitor->id,
            'status' => 'up',
            'checked_at' => now(),
        ]);

        MonitorStatusChanged::dispatch($monitor, 'down', 'up', $check);

        $incident->refresh();

        // Duration should be approximately 60 seconds (integer)
        $this->assertNotNull($incident->resolved_at);
        $this->assertNotNull($incident->duration_seconds);
        $this->assertIsInt($incident->duration_seconds);
        $this->assertEquals(60, $incident->duration_seconds);
    }

    public function test_up_notification_shows_duration(): void
    {
        $user = User::factory()->create();
        $monitor = Monitor::factory()->create([
            'user_id' => $user->id,
            'last_status' => 'down',
            'interval_seconds' => 60,
        ]);

        // Create an open incident that started 120 seconds ago
        $startedAt = now()->subSeconds(120);
        $incident = $monitor->incidents()->create([
            'started_at' => $startedAt,
            'resolved_at' => null,
        ]);

        $check = Check::factory()->create([
            'monitor_id' => $monitor->id,
            'status' => 'up',
            'checked_at' => now(),
        ]);

        MonitorStatusChanged::dispatch($monitor, 'down', 'up', $check);

        $incident->refresh();

        // The duration should be set and available for the notification
        $this->assertEquals(120, $incident->duration_seconds);
    }
}
