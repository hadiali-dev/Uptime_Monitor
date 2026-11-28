<?php

namespace Tests\Feature;

use App\Models\Check;
use App\Models\Monitor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckPruningTest extends TestCase
{
    use RefreshDatabase;

    public function test_old_checks_are_pruned(): void
    {
        $user = User::factory()->create();
        $monitor = Monitor::factory()->create(['user_id' => $user->id]);

        // Create an old check (35 days ago)
        $oldCheck = Check::factory()->create([
            'monitor_id' => $monitor->id,
            'checked_at' => now()->subDays(35),
        ]);

        // Create a recent check (5 days ago)
        $recentCheck = Check::factory()->create([
            'monitor_id' => $monitor->id,
            'checked_at' => now()->subDays(5),
        ]);

        // Run the prune command
        $this->artisan('model:prune', ['--model' => [Check::class]]);

        // Old check should be pruned
        $this->assertDatabaseMissing('checks', ['id' => $oldCheck->id]);

        // Recent check should remain
        $this->assertDatabaseHas('checks', ['id' => $recentCheck->id]);
    }

    public function test_checks_within_30_days_are_kept(): void
    {
        $user = User::factory()->create();
        $monitor = Monitor::factory()->create(['user_id' => $user->id]);

        // Create checks at various ages
        $check29Days = Check::factory()->create([
            'monitor_id' => $monitor->id,
            'checked_at' => now()->subDays(29),
        ]);

        $check30Days = Check::factory()->create([
            'monitor_id' => $monitor->id,
            'checked_at' => now()->subDays(30),
        ]);

        // Run the prune command
        $this->artisan('model:prune', ['--model' => [Check::class]]);

        // 29-day-old check should be kept (less than 30 days)
        $this->assertDatabaseHas('checks', ['id' => $check29Days->id]);

        // 30-day-old check should be kept (exactly 30 days, not older)
        $this->assertDatabaseHas('checks', ['id' => $check30Days->id]);
    }
}
