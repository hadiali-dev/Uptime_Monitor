<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMonitorRequest;
use App\Models\Monitor;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MonitorController extends Controller
{
    public function index(): View
    {
        $monitors = auth()->user()->monitors()->latest()->get();

        return view('monitors.index', [
            'monitors' => $monitors,
        ]);
    }

    public function dashboard(): View
    {
        return view('livewire.monitor-dashboard', [
            'monitors' => auth()->user()->monitors()
                ->with(['checks' => fn ($query) => $query->latest()->limit(1)])
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('monitors.create');
    }

    public function store(StoreMonitorRequest $request): RedirectResponse
    {
        auth()->user()->monitors()->create($request->validated());

        return redirect()->route('monitors.index');
    }

    public function show(Monitor $monitor): View
    {
        $this->authorize('view', $monitor);

        return view('monitors.show', [
            'monitor' => $monitor,
        ]);
    }

    public function edit(Monitor $monitor): View
    {
        $this->authorize('update', $monitor);

        return view('monitors.edit', [
            'monitor' => $monitor,
        ]);
    }

    public function update(StoreMonitorRequest $request, Monitor $monitor): RedirectResponse
    {
        $this->authorize('update', $monitor);

        $monitor->update($request->validated());

        return redirect()->route('monitors.index');
    }

    public function destroy(Monitor $monitor): RedirectResponse
    {
        $this->authorize('delete', $monitor);

        $monitor->delete();

        return redirect()->route('monitors.index');
    }

    public function clearHistory(Monitor $monitor): RedirectResponse
    {
        $this->authorize('update', $monitor);

        $monitor->checks()->delete();
        $monitor->incidents()->delete();
        $monitor->update([
            'last_checked_at' => null,
            'last_status' => null,
        ]);

        return redirect()->route('monitors.show', $monitor)
            ->with('success', 'History cleared for ' . $monitor->name . '.');
    }
}