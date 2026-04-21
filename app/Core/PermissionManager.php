<?php

namespace App\Core;

use App\Modules\Auth\Models\User;
use App\Modules\Auth\Models\Permission;
use Illuminate\Support\Facades\Cache;

class PermissionManager
{
    /**
     * Check if user has a specific permission.
     */
    public function can(User $user, string $permission): bool
    {
        // Ultra Super Admin can do everything
        if ($this->roleLevel($user) >= 100) {
            return true;
        }

        $permissions = $this->getUserPermissions($user);
        return in_array($permission, $permissions);
    }

    /**
     * Check if the user has any of the given permissions.
     */
    public function canAny(User $user, array $permissions): bool
    {
        if ($this->roleLevel($user) >= 100) {
            return true;
        }

        $userPermissions = $this->getUserPermissions($user);
        return !empty(array_intersect($permissions, $userPermissions));
    }

    /**
     * Check if the user has all of the given permissions.
     */
    public function canAll(User $user, array $permissions): bool
    {
        if ($this->roleLevel($user) >= 100) {
            return true;
        }

        $userPermissions = $this->getUserPermissions($user);
        return empty(array_diff($permissions, $userPermissions));
    }

    /**
     * Get the highest role level of the user.
     */
    public function roleLevel(User $user): int
    {
        return Cache::remember(
            "user_role_level_{$user->id}",
            now()->addMinutes(30),
            function () use ($user) {
                return $user->roles()->max('level') ?? 0;
            }
        );
    }

    /**
     * Check if user has at least the minimum role level.
     */
    public function hasMinimumLevel(User $user, int $level): bool
    {
        return $this->roleLevel($user) >= $level;
    }

    /**
     * Get all permission slugs for a user (from roles + direct).
     */
    protected function getUserPermissions(User $user): array
    {
        return Cache::remember(
            "user_permissions_{$user->id}",
            now()->addMinutes(30),
            function () use ($user) {
                $permissions = [];

                // Get permissions from all user roles
                foreach ($user->roles as $role) {
                    $rolePermissions = $role->permissions()->pluck('slug')->toArray();
                    $permissions = array_merge($permissions, $rolePermissions);
                }

                return array_unique($permissions);
            }
        );
    }

    /**
     * Clear cached permissions for a user.
     */
    public function clearCache(User $user): void
    {
        Cache::forget("user_permissions_{$user->id}");
        Cache::forget("user_role_level_{$user->id}");
    }

    /**
     * Clear all permission caches.
     */
    public function clearAllCaches(): void
    {
        Cache::flush();
    }
}
