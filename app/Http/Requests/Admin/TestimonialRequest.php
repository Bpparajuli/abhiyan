<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin() || auth()->user()->isEditor();
    }

    public function rules(): array
    {
        return [
            'customer_name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'testimonial' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'customer_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'customer_photo_selected' => 'nullable|string|max:255',
            'is_featured' => 'boolean',
        ];
    }
}
