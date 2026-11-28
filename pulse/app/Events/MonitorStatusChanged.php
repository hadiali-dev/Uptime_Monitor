<?php

namespace App\Events;
use App\Models\Monitor;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Check;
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