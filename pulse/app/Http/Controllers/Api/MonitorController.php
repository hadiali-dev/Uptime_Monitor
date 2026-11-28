<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMonitorRequest;
use App\Http\Resources\CheckResource;
use App\Http\Resources\IncidentResource;
use App\Http\Resources\MonitorResource;
use App\Models\Monitor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MonitorController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $monitors = $request->user()->monitors()->latest()->get();

        return MonitorResource::collection($monitors)->response();
    }

    public function store(StoreMonitorRequest $request): JsonResponse
    {
        $monitor = $request->user()->monitors()->create($request->validated());

        return MonitorResource::make($monitor)->response()->setStatusCode(201);
    }

    public function show(Request $request, Monitor $monitor): JsonResponse
    {
        $this->authorize('view', $monitor);

        return MonitorResource::make($monitor)->response();
    }

    public function update(StoreMonitorRequest $request, Monitor $monitor): JsonResponse
    {
        $this->authorize('update', $monitor);

        $monitor->update($request->validated());

        return MonitorResource::make($monitor)->response();
    }

    public function destroy(Request $request, Monitor $monitor): JsonResponse
    {
        $this->authorize('delete', $monitor);

        $monitor->delete();

        return response()->json(null, 204);
    }

    public function checks(Request $request, Monitor $monitor): JsonResponse
    {
        $this->authorize('view', $monitor);

        $checks = $monitor->checks()->latest('checked_at')->paginate(20);

        return CheckResource::collection($checks)->response();
    }

    public function incidents(Request $request, Monitor $monitor): JsonResponse
    {
        $this->authorize('view', $monitor);

        $incidents = $monitor->incidents()->latest('started_at')->paginate(20);

        return IncidentResource::collection($incidents)->response();
    }
}
