<?php

namespace App\Events;

use App\Models\Check;
use App\Models\Monitor;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MonitorStatusChanged
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Monitor $monitor,
        public ?string $oldStatus,
        public string $newStatus,
        public ?Check $check = null,
    ) {}
}
