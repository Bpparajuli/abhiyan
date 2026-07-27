<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:pending,in_progress,review,completed,cancelled',
            'due_date' => 'required|date',
            'due_time' => 'nullable|date_format:H:i',
            'booking_id' => 'nullable|exists:bookings,id',
            'assigned_to' => 'required|array',
            'assigned_to.*' => 'exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Task title is required',
            'priority.required' => 'Please select a priority',
            'due_date.required' => 'Due date is required',
            'assigned_to.required' => 'Please assign at least one person',
        ];
    }
}
