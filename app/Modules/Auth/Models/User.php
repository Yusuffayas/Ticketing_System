<?php

namespace App\Modules\Auth\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'uuid',
        'tenant_id',
        'avatar',
        'is_active',
        'force_password_change',
        'last_login_at',
        'preferences',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
            'force_password_change' => 'boolean',
            'preferences'       => 'array',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            if (empty($user->uuid)) {
                $user->uuid = Str::uuid()->toString();
            }
        });
    }

    // ─── Relationships ─────────────────────────────────

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function groups()
    {
        return $this->belongsToMany(UserGroup::class, 'user_group_members', 'user_id', 'group_id')
                    ->withPivot('is_leader');
    }

    // ─── Accessors ─────────────────────────────────────

    public function getHighestRoleLevelAttribute(): int
    {
        return $this->roles->max('level') ?? 0;
    }

    public function getHighestRoleAttribute(): ?Role
    {
        return $this->roles->sortByDesc('level')->first();
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=0057D9&color=fff&size=128';
    }

    // ─── Helper Methods ────────────────────────────────

    public function hasRole(string $slug): bool
    {
        return $this->roles()->where('slug', $slug)->exists();
    }

    public function hasMinimumLevel(int $level): bool
    {
        return $this->highest_role_level >= $level;
    }

    public function isUltraSuperAdmin(): bool
    {
        return $this->hasMinimumLevel(100);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasMinimumLevel(80);
    }

    public function isAdmin(): bool
    {
        return $this->hasMinimumLevel(40);
    }

    public function assignRole(Role $role): void
    {
        $this->roles()->syncWithoutDetaching([$role->id]);
    }

    public function removeRole(Role $role): void
    {
        $this->roles()->detach($role->id);
    }

    public function syncRoles(array $roleIds): void
    {
        $this->roles()->sync($roleIds);
    }

    // ─── Scopes ────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByTenant($query, $tenantId)
    {
        return $query->where('tenant_id', $tenantId);
    }
}
