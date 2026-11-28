<?php

namespace Tests\Feature;

use App\Models\Check;
use App\Models\Incident;
use App\Models\Monitor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_checks_endpoint_includes_pagination_meta(): void
    {
        $user = User::factory()->create();
        $monitor = Monitor::factory()->create(['user_id' => $user->id]);

        // Create 25 checks
        Check::factory()->count(25)->create(['monitor_id' => $monitor->id]);

        $response = $this->actingAs($user)->getJson("/api/monitors/{$monitor->id}/checks");

        $response->assertStatus(200);

        // Should have meta information for pagination
        $data = $response->json();
        $this->assertArrayHasKey('meta', $data);
        $this->assertArrayHasKey('links', $data);
    }

    public function test_incidents_endpoint_includes_pagination_meta(): void
    {
        $user = User::factory()->create();
        $monitor = Monitor::factory()->create(['user_id' => $user->id]);

        // Create 25 incidents directly
        for ($i = 0; $i < 25; $i++) {
            $monitor->incidents()->create([
                'started_at' => now()->subDays($i),
                'resolved_at' => $i > 10 ? now()->subDays($i - 10) : null,
            ]);
        }

        $response = $this->actingAs($user)->getJson("/api/monitors/{$monitor->id}/incidents");

        $response->assertStatus(200);

        // Should have meta information for pagination
        $data = $response->json();
        $this->assertArrayHasKey('meta', $data);
        $this->assertArrayHasKey('links', $data);
    }
}
