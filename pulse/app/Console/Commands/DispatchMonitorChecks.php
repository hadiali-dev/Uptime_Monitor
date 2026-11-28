<?php

namespace App\Console\Commands;

use App\Jobs\CheckMonitorJob;
use App\Models\Monitor;
use Illuminate\Console\Command;

class DispatchMonitorChecks extends Command
{
    protected $signature = 'pulse:dispatch-checks';

    protected $description = 'Dispatch check jobs for monitors that are due';

    public function handle(): void
    {
        $dispatched = 0;

        Monitor::where('is_active', true)
            ->chunkById(200, function ($monitors) use (&$dispatched) {
                foreach ($monitors as $monitor) {
                    if (! $this->isDue($monitor)) {
                        continue;
                    }

                    // Atomic claim: only one run can win this UPDATE
                    $claimed = Monitor::whereKey($monitor->id)
                        ->where(function ($query) {
                            $query->whereNull('next_check_at')
                                ->orWhere('next_check_at', '<=', now());
                        })
                        ->update([
                            'next_check_at' => now()->addSeconds($monitor->interval_seconds),
                        ]);

                    if ($claimed) {
                        CheckMonitorJob::dispatch($monitor);
                        $dispatched++;
                    }
                }
            });

        $this->info("Dispatched {$dispatched} checks");
    }

    private function isDue(Monitor $monitor): bool
    {
        if ($monitor->next_check_at !== null) {
            return $monitor->next_check_at->lte(now());
        }

        if ($monitor->last_checked_at === null) {
            return true;
        }

        return $monitor->last_checked_at
            ->copy()
            ->addSeconds($monitor->interval_seconds)
            ->lte(now());
    }
}
