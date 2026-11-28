@extends('layouts.app')
@section('title', 'New monitor — Pulse')

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 py-8 fade-in">
    <a href="{{ route('monitors.index') }}" class="text-sm text-slate-400 hover:text-slate-200 inline-flex items-center gap-1.5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        Back
    </a>

    <h1 class="text-2xl font-bold tracking-tight text-white mt-3">New monitor</h1>
    <p class="text-sm text-slate-400 mt-1">Add an HTTP endpoint to watch.</p>

    <div class="relative mt-6 fade-in-late">
        <div class="absolute -inset-px rounded-2xl bg-gradient-to-b from-white/10 to-transparent pointer-events-none"></div>
        <div class="relative bg-slate-900/60 border border-slate-700/60 rounded-2xl shadow-2xl shadow-black/40 p-6 sm:p-8 backdrop-blur-2xl">

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/30">
                    <ul class="text-sm text-rose-300 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('monitors.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-1.5">Name</label>
                    <div class="input-wrap flex items-center bg-slate-950/60 border border-slate-700 rounded-lg px-3.5">
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="My API"
                            class="w-full bg-transparent border-0 focus:outline-none focus:ring-0 text-slate-100 placeholder-slate-500 py-2.5">
                    </div>
                </div>

                <div>
                    <label for="url" class="block text-sm font-medium text-slate-300 mb-1.5">URL</label>
                    <div class="input-wrap flex items-center bg-slate-950/60 border border-slate-700 rounded-lg px-3.5">
                        <input type="url" id="url" name="url" value="{{ old('url') }}" required placeholder="https://example.com/health"
                            class="w-full bg-transparent border-0 focus:outline-none focus:ring-0 text-slate-100 placeholder-slate-500 py-2.5 font-mono text-sm">
                    </div>
                </div>

                <div>
                    <label for="interval_seconds" class="block text-sm font-medium text-slate-300 mb-1.5">Check interval</label>
                    <div class="input-wrap flex items-center gap-2 bg-slate-950/60 border border-slate-700 rounded-lg px-3.5">
                        <input type="number" id="interval_seconds" name="interval_seconds" value="{{ old('interval_seconds', 60) }}"
                            min="10" step="10" required
                            class="w-full bg-transparent border-0 focus:outline-none focus:ring-0 text-slate-100 placeholder-slate-500 py-2.5">
                        <span class="text-sm text-slate-500">seconds</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1.5">Minimum 10 seconds.</p>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                        class="btn-shimmer inline-flex items-center justify-center bg-indigo-500 hover:bg-indigo-400 text-white font-semibold rounded-lg px-5 py-2.5 transition-colors shadow-lg shadow-indigo-500/20">
                        Create monitor
                    </button>
                    <a href="{{ route('monitors.index') }}" class="text-sm text-slate-400 hover:text-slate-200">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
