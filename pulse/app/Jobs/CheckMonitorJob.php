<?php

namespace App\Jobs;

use App\Models\Monitor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class CheckMonitorJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 15;
    public int $tries = 1;

    public function __construct(
        public Monitor $monitor,)
    {}

    public function handle(): void
    {
        $startedAt = microtime(true);

        try {
            $response = Http::timeout($this->monitor->timeout_seconds ?? 10)
                ->get($this->monitor->url);

            $responseTimeMs = (int) ((microtime(true) - $startedAt) * 1000);
            $status = $response->successful() ? 'up' : 'down';

            $this->monitor->checks()->create([
                'status' => $status,
                'status_code' => $response->status(),
                'response_time_ms' => $responseTimeMs,
                'error_message' => null,
                'checked_at' => now(),
            ]);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            $this->monitor->checks()->create([
                'status' => 'down',
                'status_code' => null,
                'response_time_ms' => null,
                'error_message' => $e->getMessage(),
                'checked_at' => now(),
            ]);
        }

        $this->monitor->update([
            'last_checked_at' => now(),
        ]);
    }
}