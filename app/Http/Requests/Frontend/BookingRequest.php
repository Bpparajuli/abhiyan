<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class BookingStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'nullable|array',
            'travel_start_date' => 'required|date|after:today',
            'travel_end_date' => 'required|date|after:travel_start_date',
            'number_of_travelers' => 'required|integer|min:1|max:20',
            'special_requests' => 'nullable|string',
            'traveler_details' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Please enter your full name',
            'customer_email.required' => 'Please enter your email address',
            'customer_email.email' => 'Please enter a valid email address',
            'customer_phone.required' => 'Please enter your phone number',
            'travel_start_date.after' => 'Travel date must be in the future',
        ];
    }
}
