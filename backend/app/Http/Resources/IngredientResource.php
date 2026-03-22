<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IngredientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'unit' => $this->unit,
            'current_quantity' => $this->current_quantity,
            'minimum_quantity' => $this->minimum_quantity,
            'is_active' => $this->is_active,
            'is_low' => $this->is_low,
        ];
    }
}
