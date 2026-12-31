<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TransportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'type' => 'required|in:bus,train,taxi,van,minibus,coach',
            'name' => 'required|string|max:255',
            'from_location' => 'required|string|max:255',
            'to_location' => 'required|string|max:255',
            'price_per_person' => 'required|numeric|min:0',
            'capacity' => 'nullable|integer|min:1',
            'departure_times' => 'nullable|array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'short_description' => 'nullable|string|max:500',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'featured_image_selected' => 'nullable|string|max:255',
        ];
    }
}
