<?php

namespace App\Http\Requests;

use App\Models\RestaurantTable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRestaurantTableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'number' => ['required', 'string', 'max:50', 'unique:restaurant_tables,number'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['sometimes', Rule::in([
                RestaurantTable::STATUS_FREE,
                RestaurantTable::STATUS_RESERVED,
                RestaurantTable::STATUS_OCCUPIED,
                RestaurantTable::STATUS_CLEANING,
            ])],
            'location' => ['nullable', 'string', 'max:255'],
        ];
    }
}
