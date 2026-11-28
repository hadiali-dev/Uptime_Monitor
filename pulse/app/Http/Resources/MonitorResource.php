<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MonitorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'url' => $this->url,
            'interval_seconds' => $this->interval_seconds,
            'is_active' => $this->is_active,
            'status' => $this->last_status,
            'last_checked_at' => $this->last_checked_at,
        ];
    }
}
