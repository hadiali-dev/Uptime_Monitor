<?php

namespace App\Livewire;

use App\Models\Monitor;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('{monitor.name} — Pulse')]
class MonitorShow extends Component
{
    use AuthorizesRequests;

    public Monitor $monitor;

    public function mount(Monitor $monitor)
    {
        $this->monitor = $monitor;
        $this->authorize('view', $monitor);
    }

    public function render()
    {
        return view('livewire.monitor-show');
    }

    public function refresh(): void
    {
        $this->monitor->refresh();
    }
}
