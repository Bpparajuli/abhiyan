<?php

namespace App\Models;

use App\Models\Booking\Booking;
use App\Models\Crm\Customer;
use App\Models\Crm\Lead;
use App\Models\Crm\Task;
use App\Models\Travel\Hotel;
use App\Models\Travel\Package;
use App\Traits\HasRolesAndPermissions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRolesAndPermissions;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'last_login_at',
        'phone',
        'avatar',
        'preferences',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'preferences' => 'array',
    ];

    public function tasksAssigned()
    {
        return $this->belongsToMany(Task::class, 'task_assignments', 'user_id', 'task_id')
            ->withPivot('status', 'accepted_at', 'rejection_reason')
            ->withTimestamps();
    }

    public function tasksCreated()
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    public function bookingsCreated()
    {
        return $this->hasMany(Booking::class, 'created_by');
    }

    public function assignedCustomers()
    {
        return $this->hasMany(Customer::class, 'assigned_to');
    }

    public function assignedLeads()
    {
        return $this->hasMany(Lead::class, 'assigned_to');
    }

    public function createdPackages()
    {
        return $this->hasMany(Package::class, 'created_by');
    }

    public function createdHotels()
    {
        return $this->hasMany(Hotel::class, 'created_by');
    }

    public function getRoleBadgeAttribute(): string
    {
        return match ($this->role) {
            'super_admin' => 'bg-red-600',
            'admin' => 'bg-blue-600',
            'editor' => 'bg-green-600',
            'staff' => 'bg-yellow-600',
            default => 'bg-gray-600',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'active' => 'bg-green-100 text-green-800',
            'inactive' => 'bg-yellow-100 text-yellow-800',
            'suspended' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
