<?php

namespace App\Http\Controllers;

use App\Models\StatusPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatusPageController extends Controller
{
    public function index(): View
    {
        $statusPages = auth()->user()->statusPages()->latest()->get();

        return view('status-pages.index', [
            'statusPages' => $statusPages,
        ]);
    }

    public function create(): View
    {
        $monitors = auth()->user()->monitors;

        return view('status-pages.create', [
            'monitors' => $monitors,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $ownedMonitorIds = auth()->user()->monitors()->pluck('id');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|alpha_dash|max:255|unique:status_pages,slug',
            'monitor_ids' => 'required|array',
            'monitor_ids.*' => 'in:'.$ownedMonitorIds->implode(','),
        ]);

        $page = auth()->user()->statusPages()->create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
        ]);

        $page->monitors()->attach($validated['monitor_ids']);

        return redirect()->route('status-pages.index');
    }

    public function destroy(StatusPage $statusPage): RedirectResponse
    {
        $this->authorize('delete', $statusPage);

        $statusPage->delete();

        return redirect()->route('status-pages.index');
    }
}
