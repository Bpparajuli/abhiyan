<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class EmailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'to_email' => 'required|email',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'cc' => 'nullable|string',
            'bcc' => 'nullable|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'to_email.required' => 'Recipient email is required',
            'to_email.email' => 'Please enter a valid email address',
            'subject.required' => 'Subject is required',
            'body.required' => 'Message body is required',
        ];
    }
}
