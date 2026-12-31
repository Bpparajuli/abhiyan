<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class HotelRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->user()->isAdmin();
    }

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'star_rating' => 'required|integer|min:1|max:5',
            'description' => 'required|string',
            'base_price_per_night' => 'required|numeric|min:0',
            'featured_image' => 'required_without:featured_image_selected|nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'featured_image_selected' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['featured_image'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096';
        }

        return $rules;
    }
}
