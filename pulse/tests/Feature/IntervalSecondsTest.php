<?php

namespace Tests\Feature;

use App\Jobs\CheckMonitorJob;
use App\Models\Monitor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class IntervalSecondsTest extends TestCase
{
    use RefreshDatabase;

    public function test_monitor_without_interval_gets_default_60(): void
    {
        $user = User::factory()->create();
        
        $monitor = Monitor::create([
            'name' => 'Test Monitor',
            'url' => 'https://example.com',
            'user_id' => $user->id,
            // interval_seconds not specified
        ]);

        $this->assertEquals(60, $monitor->interval_seconds);
    }

    public function test_interval_of_1_is_rejected(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/monitors', [
            'name' => 'Test Monitor',
            'url' => 'https://example.com',
            'interval_seconds' => 1,
        ]);

        $response->assertSessionHasErrors('interval_seconds');
    }

    public function test_valid_interval_is_accepted(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/monitors', [
            'name' => 'Test Monitor',
            'url' => 'https://example.com',
            'interval_seconds' => 120,
        ]);

        $response->assertSessionHasNoErrors();
    }

    public function test_never_checked_monitor_is_dispatched(): void
    {
        Queue::fake();
        
        $user = User::factory()->create();
        $monitor = Monitor::factory()->create([
            'user_id' => $user->id,
            'is_active' => true,
            'last_checked_at' => null, // Never checked
            'interval_seconds' => 60,
        ]);

        $this->artisan('pulse:dispatch-checks');

        // The monitor should have been dispatched (since it was never checked)
        Queue::assertPushed(CheckMonitorJob::class, function ($job) use ($monitor) {
            return $job->monitor->id === $monitor->id;
        });
    }

    public function test_monitor_with_recent_check_is_not_dispatched(): void
    {
        Queue::fake();
        
        $user = User::factory()->create();
        $monitor = Monitor::factory()->create([
            'user_id' => $user->id,
            'is_active' => true,
            'last_checked_at' => now()->subSeconds(30), // Checked 30 seconds ago
            'interval_seconds' => 60, // 60 second interval
        ]);

        $this->artisan('pulse:dispatch-checks');

        // Should not be dispatched (not due yet)
        Queue::assertNotPushed(CheckMonitorJob::class, function ($job) use ($monitor) {
            return $job->monitor->id === $monitor->id;
        });
    }
}
