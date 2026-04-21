<?php

namespace App\Modules\Auth\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'level',
        'is_system',
    ];

    protected function casts(): array
    {
        return [
            'level'     => 'integer',
            'is_system' => 'boolean',
        ];
    }

    // ─── Relationships ─────────────────────────────────

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles');
    }

    // ─── Helper Methods ────────────────────────────────

    public function grantPermission(Permission $permission): void
    {
        $this->permissions()->syncWithoutDetaching([$permission->id]);
    }

    public function revokePermission(Permission $permission): void
    {
        $this->permissions()->detach($permission->id);
    }

    public function hasPermission(string $slug): bool
    {
        return $this->permissions()->where('slug', $slug)->exists();
    }

    // ─── Scopes ────────────────────────────────────────

    public function scopeByLevel($query, int $maxLevel)
    {
        return $query->where('level', '<=', $maxLevel);
    }

    public function scopeSystem($query)
    {
        return $query->where('is_system', true);
    }
}
