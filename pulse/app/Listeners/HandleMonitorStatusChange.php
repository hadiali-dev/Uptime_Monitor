<?php

namespace App\Listeners;

use App\Events\MonitorStatusChanged;
use App\Models\Monitor;
use App\Services\Notifier;
use Illuminate\Support\Facades\Log;

class HandleMonitorStatusChange
{
    public function __construct(private Notifier $notifier) {}

    public function handle(MonitorStatusChanged $event): void
    {
        $monitor = $event->monitor;
        $newStatus = $event->newStatus;
        if ($newStatus === 'down') {
            $open = $monitor->incidents()->whereNull('resolved_at')->latest('started_at')->first();
            if (! $open) {
                $monitor->incidents()->create([
                    'started_at'  => now(),
                    'resolved_at' => null,
                ]);
            }
        } elseif ($newStatus === 'up') {
            $open = $monitor->incidents()->whereNull('resolved_at')->latest('started_at')->first();
            if ($open) {
                $open->update([
                    'resolved_at' => now(),
                    'duration_seconds' => (int) $open->started_at->diffInSeconds(now()),
                ]);
            }
        }

        // Notify the owner (if there is one).
        // Email is NOT sent here - it's handled by SendStatusChangeNotification (queued).
        // Webhooks ARE sent here for immediate delivery.
        $user = $monitor->user;
        if ($user) {
            try {
                $this->notifier->statusChanged($monitor, $user->id, $newStatus, sendEmail: false);
            } catch (\Throwable $e) {
                Log::warning('pulse.notify_failed', ['err' => $e->getMessage()]);
            }
        }
    }
}
