@extends('layouts.app')
@section('title', 'Settings — Pulse')

@section('content')
@php
    $success = session('success');
@endphp

<div class="max-w-xl mx-auto px-4 sm:px-6 py-8 fade-in">

    <h1 class="text-2xl font-bold tracking-tight text-white">Settings</h1>
    <p class="text-sm text-slate-400 mt-1">Your account details and notification address.</p>

    @if ($success)
        <div class="mt-5 p-3.5 rounded-lg bg-indigo-500/10 border border-indigo-500/30 text-sm text-indigo-300">{{ $success }}</div>
    @endif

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

            <form method="POST" action="{{ route('settings.profile') }}" class="space-y-4">
                @csrf @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-1.5">Name</label>
                    <div class="input-wrap flex items-center bg-slate-950/60 border border-slate-700 rounded-lg px-3.5">
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255"
                            class="w-full bg-transparent border-0 focus:outline-none focus:ring-0 text-slate-100 placeholder-slate-500 py-2.5">
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-300 mb-1.5">Email</label>
                    <div class="input-wrap flex items-center bg-slate-950/60 border border-slate-700 rounded-lg px-3.5">
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                            pattern="[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}"
                            title="Use the format you@example.com"
                            class="w-full bg-transparent border-0 focus:outline-none focus:ring-0 text-slate-100 placeholder-slate-500 py-2.5">
                    </div>
                    <p class="text-xs text-slate-500 mt-1.5">Notifications will be sent to this email.</p>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="btn-shimmer inline-flex items-center justify-center bg-indigo-500 hover:bg-indigo-400 text-white font-semibold rounded-lg px-5 py-2.5 transition-colors shadow-lg shadow-indigo-500/20">
                        Save changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
