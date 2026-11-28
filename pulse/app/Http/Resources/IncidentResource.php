<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IncidentResource extends JsonResource
{
    // IncidentResource
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'started_at' => $this->started_at,
            'resolved_at' => $this->resolved_at,
            'duration_seconds' => $this->duration_seconds,
        ];
    }
}
