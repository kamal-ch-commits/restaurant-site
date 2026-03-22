<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client.full_name' => ['required', 'string', 'max:255'],
            'client.phone' => ['nullable', 'string', 'max:50'],
            'client.email' => ['nullable', 'email', 'max:255'],
            'client.notes' => ['nullable', 'string'],
            'restaurant_table_id' => ['required', 'integer', Rule::exists('restaurant_tables', 'id')],
            'guest_count' => ['required', 'integer', 'min:1'],
            'reserved_from' => ['required', 'date'],
            'reserved_until' => ['required', 'date', 'after:reserved_from'],
            'status' => ['sometimes', Rule::in(['pending', 'confirmed', 'seated', 'completed', 'cancelled'])],
            'notes' => ['nullable', 'string'],
        ];
    }
}
