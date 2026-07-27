<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Booking\Booking;
use App\Models\Crm\Task;
use App\Models\Settings\StaffConfig;
use App\Models\Travel\Hotel;
use App\Models\Travel\Package;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasRolesAndPermissions;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;
    use HasRolesAndPermissions;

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

    // Role check methods
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin' || $this->isSuperAdmin();
    }

    public function isEditor(): bool
    {
        return $this->role === 'editor' || $this->isAdmin();
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }
    // Add these methods to the User model
    public function tasksAssigned()
    {
        return $this->belongsToMany(Task::class, 'task_assignments', 'user_id', 'task_id');
    }

    public function tasksCreated()
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    public function bookingsCreated()
    {
        return $this->hasMany(Booking::class, 'created_by');
    }
    public function hasRole(string $role): bool
    {
        if ($this->isSuperAdmin()) return true;
        return $this->role === $role;
    }

    // Relationships (will be filled later)
    public function staffConfig()
    {
        return $this->hasOne(StaffConfig::class);
    }

    public function createdPackages()
    {
        return $this->hasMany(Package::class, 'created_by');
    }

    public function createdHotels()
    {
        return $this->hasMany(Hotel::class, 'created_by');
    }


    // Helper method to get role badge color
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
