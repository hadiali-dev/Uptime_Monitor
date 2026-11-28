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
    $due = fn ($q) => $q->whereNull('next_check_at')
                        ->orWhere('next_check_at', '<=', now());

    Monitor::where('is_active', true)
        ->where($due)
        ->chunkById(200, function ($monitors) use (&$dispatched, $due) {
            foreach ($monitors as $monitor) {
                // Atomic claim: only one run can win this UPDATE
                $claimed = Monitor::whereKey($monitor->id)
                    ->where($due)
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
}