<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GuideProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'bio' => 'required|string',
            'languages' => 'nullable|array',
            'specializations' => 'nullable|array',
            'years_experience' => 'integer|min:0|max:50',
            'daily_rate' => 'required|numeric|min:0',
            'hourly_rate' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'profile_image_selected' => 'nullable|string|max:255',
            'portfolio_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'portfolio_images_selected' => 'nullable|array',
            'portfolio_images_selected.*' => 'string|max:255',
        ];

        if ($this->isMethod('POST')) {
            $rules['profile_image'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Guide name is required',
            'bio.required' => 'Biography is required',
            'daily_rate.required' => 'Daily rate is required',
        ];
    }
}
