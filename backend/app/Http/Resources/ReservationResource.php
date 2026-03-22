<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'guest_count' => $this->guest_count,
            'reserved_from' => $this->reserved_from,
            'reserved_until' => $this->reserved_until,
            'status' => $this->status,
            'notes' => $this->notes,
            'client' => $this->client,
            'table' => new TableResource($this->whenLoaded('table')),
        ];
    }
}
