<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CheckResource extends JsonResource
{
    // CheckResource
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'status_code' => $this->status_code,
            'response_time_ms' => $this->response_time_ms,
            'error_message' => $this->error_message,
            'checked_at' => $this->checked_at,
        ];
    }
}
