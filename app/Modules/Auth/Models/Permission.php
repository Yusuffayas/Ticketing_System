<?php

namespace App\Modules\Auth\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = [
        'module',
        'name',
        'slug',
        'description',
    ];

    // ─── Relationships ─────────────────────────────────

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permissions');
    }

    // ─── Scopes ────────────────────────────────────────

    public function scopeByModule($query, string $module)
    {
        return $query->where('module', $module);
    }
}
