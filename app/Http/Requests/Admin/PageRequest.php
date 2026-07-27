<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin() || auth()->user()->isEditor();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'template' => 'required|in:default,full_width,landing',
            'is_active' => 'boolean',
            'custom_css' => 'nullable|string',
            'seo.meta_title' => 'nullable|string|max:70',
            'seo.meta_description' => 'nullable|string|max:160',
            'seo.meta_keywords' => 'nullable|string|max:255',
        ];
    }
}
