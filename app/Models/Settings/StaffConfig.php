<?php

namespace App\Models\Settings;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffConfig extends Model
{
    use HasFactory;

    protected $table = 'staff_configs';

    protected $fillable = [
        'user_id',
        'configured_by',
        'module_access',
        'packages_permission',
        'packages_selected_ids',
        'hotels_permission',
        'hotels_selected_ids',
        'transports_permission',
        'transports_selected_ids',
        'rentals_permission',
        'rentals_selected_ids',
        'guides_permission',
        'guides_selected_ids',
        'bookings_permission',
        'blog_permission',
        'pages_permission',
        'can_view_assigned_tasks',
        'can_update_task_status',
        'can_create_tasks',
        'can_assign_tasks_to_others',
        'notification_preferences',
    ];

    protected $casts = [
        'module_access' => 'array',
        'packages_selected_ids' => 'array',
        'hotels_selected_ids' => 'array',
        'transports_selected_ids' => 'array',
        'rentals_selected_ids' => 'array',
        'guides_selected_ids' => 'array',
        'notification_preferences' => 'array',
        'can_view_assigned_tasks' => 'boolean',
        'can_update_task_status' => 'boolean',
        'can_create_tasks' => 'boolean',
        'can_assign_tasks_to_others' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function configuredBy()
    {
        return $this->belongsTo(User::class, 'configured_by');
    }

    public function hasModuleAccess($module): bool
    {
        return in_array($module, $this->module_access ?? []);
    }

    public function canEditModel($model, $module): bool
    {
        $permissionField = $module . '_permission';
        $permission = $this->{$permissionField} ?? 'none';

        switch ($permission) {
            case 'none':
                return false;
            case 'self_only':
                return $model->created_by == $this->user_id;
            case 'selected':
                $selectedIds = $this->{$module . '_selected_ids'} ?? [];
                return in_array($model->id, $selectedIds);
            case 'all':
                return true;
            default:
                return false;
        }
    }
}
