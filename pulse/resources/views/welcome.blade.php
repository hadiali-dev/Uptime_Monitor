@extends('layouts.app')
@section('title', 'Pulse — Uptime monitoring')

@section('content')
<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center p-4">
    <div class="w-full max-w-3xl text-center fade-in">

        <div class="relative inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-600 shadow-lg shadow-indigo-500/20 mb-6">
            <span class="pulse-ring"></span>
            <span class="pulse-ring delay-1"></span>
            <svg class="w-7 h-7 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
        </div>

        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white">Pulse</h1>
        <p class="mt-3 text-slate-400 text-base sm:text-lg max-w-xl mx-auto">
            Uptime monitoring for your HTTP endpoints. Status, response time, and incident history in one place.
        </p>

        <div class="mt-8 flex items-center justify-center gap-3">
            @auth
                <a href="{{ route('monitors.index') }}"
                   class="btn-shimmer inline-flex items-center justify-center bg-indigo-500 hover:bg-indigo-400 text-white font-semibold rounded-lg px-5 py-2.5 transition-colors shadow-lg shadow-indigo-500/20">
                    Open dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="btn-shimmer inline-flex items-center justify-center bg-indigo-500 hover:bg-indigo-400 text-white font-semibold rounded-lg px-5 py-2.5 transition-colors shadow-lg shadow-indigo-500/20">
                    Sign in
                </a>
                <a href="{{ route('register') }}"
                   class="inline-flex items-center justify-center bg-slate-900/60 hover:bg-slate-800/60 border border-slate-700 text-slate-200 font-semibold rounded-lg px-5 py-2.5 transition-colors">
                    Create account
                </a>
            @endauth
        </div>

        <div class="mt-14 grid grid-cols-1 sm:grid-cols-3 gap-3 text-left fade-in-late">
            <div class="bg-slate-900/50 border border-slate-800 rounded-xl p-4">
                <div class="text-xs uppercase tracking-wider text-slate-500">Checks</div>
                <div class="mt-1.5 text-slate-200 text-sm">HTTP probes on a configurable interval, with timeouts and retries.</div>
            </div>
            <div class="bg-slate-900/50 border border-slate-800 rounded-xl p-4">
                <div class="text-xs uppercase tracking-wider text-slate-500">Status</div>
                <div class="mt-1.5 text-slate-200 text-sm">Per-monitor state — up, down, and when it last responded.</div>
            </div>
            <div class="bg-slate-900/50 border border-slate-800 rounded-xl p-4">
                <div class="text-xs uppercase tracking-wider text-slate-500">Incidents</div>
                <div class="mt-1.5 text-slate-200 text-sm">Open an incident on first failure, resolve and time it on recovery.</div>
            </div>
        </div>
    </div>
</div>
@endsection
