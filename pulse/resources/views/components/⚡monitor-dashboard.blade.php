<?php

use Livewire\Component;
use App\Models\Monitor;

new class extends Component
{
    public function monitors()
    {
        return Monitor::where('user_id', auth()->id())
            ->with(['checks' => fn ($query) => $query->latest()->limit(1)])
            ->get();
    }

    public function with(): array
    {
        return [
            'monitors' => $this->monitors(),
        ];
    }
};
?>

<div wire:poll.3s>
    <h1 class="text-xl font-bold mb-4">Your Monitors</h1>

    <div class="space-y-2">
        @forelse ($monitors as $monitor)
            <div class="flex items-center justify-between p-3 border rounded">
                <div>
                    <p class="font-medium">{{ $monitor->name }}</p>
                    <p class="text-sm text-gray-500">{{ $monitor->url }}</p>
                </div>
                <span class="px-2 py-1 rounded text-sm {{ $monitor->status === 'up' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ ucfirst($monitor->status) }}
                </span>
            </div>
        @empty
            <p class="text-gray-500">No monitors yet.</p>
        @endforelse
    </div>
</div>