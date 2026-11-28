@extends('layouts.app')
@section('title', 'Monitors — Pulse')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 fade-in">

    <div class="flex items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-white">Monitors</h1>
            <p class="text-sm text-slate-400 mt-1">
                {{ $monitors->count() }} {{ \Illuminate\Support\Str::plural('monitor', $monitors->count()) }}
                @if($monitors->where('is_active', true)->count() !== $monitors->count())
                    · {{ $monitors->where('is_active', true)->count() }} active
                @endif
            </p>
        </div>
        <a href="{{ route('monitors.create') }}"
           class="btn-shimmer inline-flex items-center gap-2 bg-indigo-500 hover:bg-indigo-400 text-white font-semibold rounded-lg px-4 py-2.5 transition-colors shadow-lg shadow-indigo-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            New monitor
        </a>
    </div>

    @if (session('success'))
        <div class="mb-5 p-3.5 rounded-lg bg-indigo-500/10 border border-indigo-500/30 text-sm text-indigo-300">
            {{ session('success') }}
        </div>
    @endif

    @if($monitors->isEmpty())
        <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-12 text-center fade-in-late">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-slate-800/80 mb-5">
                <svg class="w-6 h-6 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <h2 class="text-slate-200 font-semibold text-lg">No monitors yet</h2>
            <p class="text-sm text-slate-400 mt-2 max-w-sm mx-auto">Add your first endpoint to start tracking its uptime and receive instant alerts.</p>
            <a href="{{ route('monitors.create') }}"
               class="mt-6 inline-flex items-center gap-2 bg-indigo-500 hover:bg-indigo-400 text-white font-semibold rounded-lg px-5 py-2.5 transition-all shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                New monitor
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach($monitors as $monitor)
                @php
                    $status = $monitor->last_status;
                    $next = $monitor->last_checked_at
                        ? $monitor->last_checked_at->copy()->addSeconds($monitor->interval_seconds)
                        : null;
                @endphp
                <a href="{{ route('monitors.show', $monitor) }}"
                   class="group relative bg-slate-900/60 border border-slate-800 rounded-2xl p-5 hover:border-slate-700 hover:bg-slate-900/80 transition-all duration-200">

                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2.5">
                                @if($status === 'up')
                                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-lg shadow-emerald-400/30"></span>
                                @elseif($status === 'down')
                                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-rose-400 shadow-lg shadow-rose-400/30 animate-pulse"></span>
                                @else
                                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-slate-600"></span>
                                @endif
                                <h3 class="font-semibold text-slate-100 truncate group-hover:text-white transition-colors">{{ $monitor->name }}</h3>
                                @if(!$monitor->is_active)
                                    <span class="text-[10px] uppercase tracking-wider px-1.5 py-0.5 rounded bg-slate-800 text-slate-400">Paused</span>
                                @endif
                            </div>
                            <p class="text-sm text-slate-500 truncate mt-1 font-mono group-hover:text-slate-400 transition-colors">{{ $monitor->url }}</p>
                        </div>

                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <span onclick="event.preventDefault(); window.location='{{ route('monitors.edit', $monitor) }}'"
                                  class="p-1.5 rounded-lg text-slate-500 hover:text-white hover:bg-slate-800 cursor-pointer transition-colors"
                                  title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </span>
                            <form method="POST" action="{{ route('monitors.destroy', $monitor) }}"
                                  onsubmit="event.preventDefault(); if (confirm('Delete this monitor?')) this.submit();">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-slate-500 hover:text-rose-400 hover:bg-rose-500/10 transition-colors" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center gap-3 text-xs text-slate-500">
                        <span class="inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $monitor->interval_seconds }}s
                        </span>
                        <span class="text-slate-700">·</span>
                        @if($monitor->last_checked_at)
                            <span class="truncate">checked {{ $monitor->last_checked_at->diffForHumans() }}</span>
                            @if($next && $next->isFuture() && $monitor->is_active)
                                <span class="text-slate-700">·</span>
                                <span>next {{ (int) max(0, now()->diffInSeconds($next)) }}s</span>
                            @endif
                        @else
                            <span>never checked</span>
                        @endif
                    </div>

                    @if($status === 'up')
                        <div class="absolute top-4 right-4 w-1.5 h-1.5 rounded-full bg-emerald-400 opacity-60 group-hover:opacity-100 transition-opacity"></div>
                    @elseif($status === 'down')
                        <div class="absolute top-4 right-4 w-1.5 h-1.5 rounded-full bg-rose-400 opacity-60 group-hover:opacity-100 transition-opacity animate-pulse"></div>
                    @endif
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
