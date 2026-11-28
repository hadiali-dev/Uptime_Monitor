<?php

namespace Tests\Feature;

use App\Models\Monitor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MonitorPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_view_another_users_monitor(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        $monitor = Monitor::factory()->create(['user_id' => $user1->id]);

        $response = $this->actingAs($user2)->getJson("/api/monitors/{$monitor->id}");

        $response->assertStatus(403);
    }

    public function test_user_cannot_update_another_users_monitor(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        $monitor = Monitor::factory()->create(['user_id' => $user1->id]);

        $response = $this->actingAs($user2)->putJson("/api/monitors/{$monitor->id}", [
            'name' => 'Hacked!',
            'url' => 'https://evil.com',
        ]);

        $response->assertStatus(403);
    }

    public function test_user_cannot_delete_another_users_monitor(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        $monitor = Monitor::factory()->create(['user_id' => $user1->id]);

        $response = $this->actingAs($user2)->deleteJson("/api/monitors/{$monitor->id}");

        $response->assertStatus(403);
    }

    public function test_user_can_view_own_monitor(): void
    {
        $user = User::factory()->create();
        
        $monitor = Monitor::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->getJson("/api/monitors/{$monitor->id}");

        $response->assertStatus(200);
    }
}
