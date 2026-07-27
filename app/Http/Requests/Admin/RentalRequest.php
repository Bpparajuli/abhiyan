<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RentalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'type' => 'required|in:car,bike,scooter,bicycle,equipment',
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'pickup_address' => 'required|string',
            'price_per_day' => 'required|numeric|min:0',
            'security_deposit' => 'nullable|numeric|min:0',
            'features' => 'nullable|array',
            'quantity_available' => 'integer|min:0',
            'is_available' => 'boolean',
        ];
    }
}
