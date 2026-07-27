<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StaffConfigRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'module_access' => 'nullable|array',
            'packages_permission' => 'required|in:none,self_only,selected,all',
            'packages_selected_ids' => 'nullable|array',
            'hotels_permission' => 'required|in:none,self_only,selected,all',
            'hotels_selected_ids' => 'nullable|array',
            'transports_permission' => 'required|in:none,self_only,selected,all',
            'transports_selected_ids' => 'nullable|array',
            'rentals_permission' => 'required|in:none,self_only,selected,all',
            'rentals_selected_ids' => 'nullable|array',
            'guides_permission' => 'required|in:none,self_only,selected,all',
            'guides_selected_ids' => 'nullable|array',
            'bookings_permission' => 'required|in:none,view_only,edit_self_created,edit_all',
            'blog_permission' => 'required|in:none,edit_self,edit_all',
            'pages_permission' => 'required|in:none,edit_all',
            'can_view_assigned_tasks' => 'boolean',
            'can_update_task_status' => 'boolean',
            'can_create_tasks' => 'boolean',
            'can_assign_tasks_to_others' => 'boolean',
        ];
    }
}
