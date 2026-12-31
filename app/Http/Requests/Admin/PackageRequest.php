<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PackageRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->user()->isAdmin();
    }

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'short_description' => 'required|string|max:500',
            'full_description' => 'required|string',
            'destination' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'duration_days' => 'required|integer|min:1|max:365',
            'price' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:8',
            'is_price_on_request' => 'boolean',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'tour_type' => 'nullable|in:group,private',
            'featured_image' => 'required_without:featured_image_selected|nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'featured_image_selected' => 'nullable|string|max:255',
            'social_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'social_image_selected' => 'nullable|string|max:255',
            'max_group_size' => 'nullable|integer|min:1|max:1000',
            'min_group_size' => 'nullable|integer|min:1|max:1000',
            'difficulty_level' => 'nullable|in:easy,moderate,difficult,expert',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,webp|max:4096',
            'gallery_images_selected' => 'nullable|array',
            'gallery_images_selected.*' => 'string|max:255',
            'gallery_captions' => 'nullable|array',
            'new_gallery_captions' => 'nullable|array',
            'remove_gallery' => 'nullable|array',
            'best_season' => 'nullable|array',
            'best_season.*' => 'string|max:10',
            'traveler_types' => 'nullable|array',
            'traveler_types.*' => 'string|max:100',
            'activities' => 'nullable|array',
            'activities.*' => 'string|max:150',
            'itinerary' => 'nullable',
            'inclusions' => 'nullable|string',
            'exclusions' => 'nullable|string',
            'seo_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'canonical_url' => 'nullable|string|max:255',
            'important_notes' => 'nullable|string',
            'travel_requirements' => 'nullable|string',
            'cancellation_policy' => 'nullable|string',
            'booking_conditions' => 'nullable|string',
            'faqs' => 'nullable',
            'status' => 'nullable|in:draft,published,inactive',
            'destinations' => 'nullable|array',
            'destinations.*' => 'integer|exists:destinations,id',
            'primary_destination' => 'nullable|integer|exists:destinations,id',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['featured_image'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096';
        }

        return $rules;
    }
}
