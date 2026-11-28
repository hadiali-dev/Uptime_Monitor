<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RateLimitingTest extends TestCase
{
    use RefreshDatabase;

    public function test_sixth_login_attempt_returns_429(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Make 5 successful login attempts (they will all pass rate limiting)
        for ($i = 1; $i <= 5; $i++) {
            $response = $this->postJson('/api/login', [
                'email' => 'test@example.com',
                'password' => 'wrong-password',
            ]);
            // First 5 should not be rate limited (though auth will fail)
            $this->assertNotEquals(429, $response->status(), "Attempt $i should not be rate limited");
        }

        // 6th attempt should be rate limited
        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(429);
    }

    public function test_register_is_rate_limited(): void
    {
        // Make 5 registration attempts
        for ($i = 1; $i <= 5; $i++) {
            $response = $this->postJson('/api/register', [
                'name' => 'User' . $i,
                'email' => "user$i@example.com",
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);
            // First 5 should not be rate limited
            $this->assertNotEquals(429, $response->status(), "Attempt $i should not be rate limited");
        }

        // 6th attempt should be rate limited
        $response = $this->postJson('/api/register', [
            'name' => 'User6',
            'email' => 'user6@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(429);
    }
}
