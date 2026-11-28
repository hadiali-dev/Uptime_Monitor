<?php

namespace App\Jobs;

use App\Models\Monitor;
use App\Services\UrlValidator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use App\Events\MonitorStatusChanged;
class CheckMonitorJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 15;
    public int $tries = 1;
    public int $uniqueFor = 60;

    public function __construct(
        public Monitor $monitor,)
    {}

    public function uniqueId(): string
    {
        return 'check-monitor-' . $this->monitor->id;
    }

    public function handle(UrlValidator $urlValidator): void
    {
        $startedAt = microtime(true);

        // Validate URL before making request (SSRF protection)
        $validation = $urlValidator->validate($this->monitor->url);
        if (!$validation['valid']) {
            $check = $this->monitor->checks()->create([
                'status' => 'down',
                'status_code' => null,
                'response_time_ms' => null,
                'error_message' => 'URL blocked: ' . $validation['error'],
                'checked_at' => now(),
            ]);
            $this->handleStatusChange($check);
            return;
        }

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Pulse-Monitor/1.0',
            ])
                ->connectTimeout(5)
                ->timeout(15)
                ->get($this->monitor->url);

            $responseTimeMs = (int) ((microtime(true) - $startedAt) * 1000);
            $status = $response->successful() ? 'up' : 'down';

            $check = $this->monitor->checks()->create([
                'status' => $status,
                'status_code' => $response->status(),
                'response_time_ms' => $responseTimeMs,
                'error_message' => $response->successful() ? null : 'HTTP ' . $response->status(),
                'checked_at' => now(),
            ]);
        } catch (\Throwable $e) {
            $status = 'down';
            $check = $this->monitor->checks()->create([
                'status' => $status,
                'status_code' => null,
                'response_time_ms' => null,
                'error_message' => $e->getMessage(),
                'checked_at' => now(),
            ]);
        }

        $this->handleStatusChange($check);
    }

    private function handleStatusChange($check): void
    {
        $oldStatus = $this->monitor->last_status;
        $status = $check->status;

        $this->monitor->update([
            'last_checked_at' => now(),
            'last_status' => $status,
        ]);

        if ($oldStatus !== $status) {
            MonitorStatusChanged::dispatch($this->monitor, $oldStatus, $status, $check);
        }
    }
}