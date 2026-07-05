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
        $monitors = Monitor::where('is_active', true)->get();

        foreach ($monitors as $monitor) {
            $due = $monitor->last_checked_at === null
                || $monitor->last_checked_at->addSeconds($monitor->interval_seconds)->isPast();

            if ($due) {
                CheckMonitorJob::dispatch($monitor);
                $this->info("Dispatched check for: {$monitor->name}");
            }
        }
    }
}