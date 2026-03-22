<?php

namespace App\Http\Requests;

use App\Models\RestaurantTable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRestaurantTableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tableId = $this->route('table')?->id;

        return [
            'number' => ['required', 'string', 'max:50', Rule::unique('restaurant_tables', 'number')->ignore($tableId)],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in([
                RestaurantTable::STATUS_FREE,
                RestaurantTable::STATUS_RESERVED,
                RestaurantTable::STATUS_OCCUPIED,
                RestaurantTable::STATUS_CLEANING,
            ])],
            'location' => ['nullable', 'string', 'max:255'],
        ];
    }
}
