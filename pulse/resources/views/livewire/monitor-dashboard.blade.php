@extends('layouts.app')
@section('title', 'Dashboard — Pulse')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 fade-in">
    <h1 class="text-2xl font-bold tracking-tight text-white mb-6">Your Monitors</h1>

    <div class="space-y-2">
        @forelse ($monitors as $monitor)
            @php $lastCheck = $monitor->checks->first(); @endphp
            <div class="flex items-center justify-between p-3 border border-slate-800 rounded-xl bg-slate-900/60">
                <div>
                    <p class="font-medium text-slate-200">{{ $monitor->name }}</p>
                    <p class="text-sm text-slate-500 font-mono">{{ $monitor->url }}</p>
                    @if ($lastCheck)
                        <p class="text-xs text-slate-600 mt-1">
                            Checked {{ $lastCheck->created_at->diffForHumans() }}
                            @if ($lastCheck->response_time_ms)
                                &middot; {{ $lastCheck->response_time_ms }}ms
                            @endif
                        </p>
                    @endif
                </div>
                <span class="px-2 py-1 rounded text-sm font-medium {{ $monitor->last_status === 'up' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-rose-500/10 text-rose-400' }}">
                    {{ ucfirst($monitor->last_status) }}
                </span>
            </div>
        @empty
            <div class="text-center py-12">
                <p class="text-slate-500">No monitors yet.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
