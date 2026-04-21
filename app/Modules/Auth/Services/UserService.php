<?php

namespace App\Modules\Auth\Services;

use App\Modules\Auth\Models\User;
use App\Modules\Auth\Models\Role;
use App\Core\PermissionManager;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService
{
    public function __construct(
        protected PermissionManager $permissionManager
    ) {}

    /**
     * Get all users with filters and pagination.
     */
    public function list(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = User::with('roles')->withTrashed(false);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (!empty($filters['role_id'])) {
            $query->whereHas('roles', fn($q) => $q->where('roles.id', $filters['role_id']));
        }

        return $query->orderBy('name')->paginate($perPage);
    }

    /**
     * Create a new user.
     */
    public function create(array $data): User
    {
        $user = User::create([
            'name'                  => $data['name'],
            'email'                 => $data['email'],
            'password'              => Hash::make($data['password']),
            'uuid'                  => Str::uuid()->toString(),
            'is_active'             => $data['is_active'] ?? true,
            'force_password_change' => $data['force_password_change'] ?? true,
        ]);

        if (!empty($data['role_ids'])) {
            $user->syncRoles($data['role_ids']);
        }

        if (!empty($data['group_ids'])) {
            $user->groups()->sync($data['group_ids']);
        }

        return $user->load('roles', 'groups');
    }

    /**
     * Update an existing user.
     */
    public function update(User $user, array $data): User
    {
        $updateData = [
            'name'      => $data['name'],
            'email'     => $data['email'],
            'is_active' => $data['is_active'] ?? $user->is_active,
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        if (isset($data['role_ids'])) {
            $user->syncRoles($data['role_ids']);
        }

        if (isset($data['group_ids'])) {
            $user->groups()->sync($data['group_ids']);
        }

        $this->permissionManager->clearCache($user);

        return $user->fresh(['roles', 'groups']);
    }

    /**
     * Delete (soft) a user.
     */
    public function delete(User $user): bool
    {
        $this->permissionManager->clearCache($user);
        return $user->delete();
    }

    /**
     * Toggle user active status.
     */
    public function toggleActive(User $user): User
    {
        $user->update(['is_active' => !$user->is_active]);
        return $user;
    }
}
