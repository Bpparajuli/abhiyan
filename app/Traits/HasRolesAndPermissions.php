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

    public function isActive(): bool
    {
        return $this->getAttribute('status') === 'active';
    }

    public function hasRole(string $role): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->getAttribute('role') === $role;
    }

    public function hasAnyRole(array $roles): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return in_array($this->getAttribute('role'), $roles, true);
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $rolePermissions = config('permissions.role_permissions.' . $this->getAttribute('role'), []);
        if (in_array('*', $rolePermissions, true) || in_array($permission, $rolePermissions, true)) {
            return true;
        }

        $module = str_contains($permission, '.') ? explode('.', $permission, 2)[0] : $permission;
        $config = $this->staffConfig;

        if ($config && $config->hasModuleAccess($module)) {
            $modulePerm = $config->{$module . '_permission'} ?? 'none';

            return $modulePerm !== 'none';
        }

        return false;
    }

    public function staffConfig()
    {
        return $this->hasOne(StaffConfig::class);
    }

    public function hasModuleAccess(string $module): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $config = $this->staffConfig;
        if (!$config) {
            return false;
        }

        return $config->hasModuleAccess($module);
    }

    public function canEditModel($model, string $module): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $config = $this->staffConfig;
        if (!$config) {
            return false;
        }

        return $config->canEditModel($model, $module);
    }
}
