<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMonitorRequest;
use App\Models\Monitor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class MonitorController extends Controller
{
    public function index(): Response
    {
        $monitors = Monitor::latest()->get();

        return response()->view('monitors.index', ['monitors' => $monitors]);
    }

  public function create(): Response
    {
        return response()->view('monitors.create');
    }

    public function store(StoreMonitorRequest $request): RedirectResponse
    {
        Monitor::create($request->validated());

        return redirect()->route('monitors.index');
    }

    public function show(Monitor $monitor)
    {
        //
    }

    public function edit(Monitor $monitor):Response
    {
      return response()->view('monitors.edit',['monitor'=>$monitor]);
    }

    public function update(StoreMonitorRequest $request, Monitor $monitor): RedirectResponse
{
    $monitor->update($request->validated());

    return redirect()->route('monitors.index');
}

    public function destroy(Monitor $monitor)
    {
        Monitor::destroy($monitor->id);
        return redirect()->route('monitors.index');
    }
}