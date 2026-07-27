<?php

namespace App\Traits;

use App\Models\Settings\StaffConfig;

trait HasRolesAndPermissions
{
    public function isSuperAdmin(): bool
    {
        return $this->getAttribute('role') === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return $this->getAttribute('role') === 'admin' || $this->isSuperAdmin();
    }

    public function isEditor(): bool
    {
        return $this->getAttribute('role') === 'editor' || $this->isAdmin();
    }

    public function isStaff(): bool
    {
        return $this->getAttribute('role') === 'staff';
    }

    public function hasRole(string $role): bool
    {
        if ($this->isSuperAdmin()) return true;
        return $this->getAttribute('role') === $role;
    }

    public function staffConfig()
    {
        return $this->hasOne(StaffConfig::class);
    }

    public function hasModuleAccess($module): bool
    {
        if ($this->isAdmin()) return true;

        $config = $this->staffConfig();
        if (!$config) return false;

        return $config->hasModuleAccess($module);
    }

    public function canEditModel($model, $module): bool
    {
        if ($this->isAdmin()) return true;

        $config = $this->staffConfig();
        if (!$config) return false;

        return $config->canEditModel($model, $module);
    }
}
