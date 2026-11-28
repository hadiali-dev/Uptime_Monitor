<?php

namespace Tests\Feature;

use App\Jobs\CheckMonitorJob;
use App\Models\Monitor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class OverlappingChecksTest extends TestCase
{
    use RefreshDatabase;

    public function test_dispatching_same_monitor_twice_results_in_one_job(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $monitor = Monitor::factory()->create(['user_id' => $user->id]);

        // Dispatch the same monitor twice
        CheckMonitorJob::dispatch($monitor);
        CheckMonitorJob::dispatch($monitor);

        // Should only have one job in the queue (the second is deduplicated)
        Queue::assertPushed(CheckMonitorJob::class, function ($job) use ($monitor) {
            return $job->monitor->id === $monitor->id;
        });
        Queue::assertPushed(CheckMonitorJob::class, 1);
    }

    public function test_different_monitors_result_in_different_jobs(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $monitor1 = Monitor::factory()->create(['user_id' => $user->id]);
        $monitor2 = Monitor::factory()->create(['user_id' => $user->id]);

        // Dispatch two different monitors
        CheckMonitorJob::dispatch($monitor1);
        CheckMonitorJob::dispatch($monitor2);

        // Should have two different jobs
        Queue::assertPushed(CheckMonitorJob::class, 2);
    }
}
