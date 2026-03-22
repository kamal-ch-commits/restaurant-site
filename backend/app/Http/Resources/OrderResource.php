<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'subtotal' => $this->subtotal,
            'tax_amount' => $this->tax_amount,
            'total' => $this->total,
            'submitted_at' => $this->submitted_at,
            'served_at' => $this->served_at,
            'paid_at' => $this->paid_at,
            'table' => new TableResource($this->whenLoaded('table')),
            'reservation' => $this->whenLoaded('reservation'),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'items' => $this->whenLoaded('items'),
            'payment' => $this->whenLoaded('payment'),
        ];
    }
}
