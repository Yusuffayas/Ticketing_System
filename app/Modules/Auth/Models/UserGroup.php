<?php

namespace App\Modules\Auth\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserGroup extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'parent_id',
    ];

    // ─── Relationships ─────────────────────────────────

    public function parent()
    {
        return $this->belongsTo(UserGroup::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(UserGroup::class, 'parent_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'user_group_members', 'group_id', 'user_id')
                    ->withPivot('is_leader');
    }

    public function leaders()
    {
        return $this->members()->wherePivot('is_leader', true);
    }

    // ─── Helper Methods ────────────────────────────────

    public function addMember(User $user, bool $isLeader = false): void
    {
        $this->members()->syncWithoutDetaching([
            $user->id => ['is_leader' => $isLeader]
        ]);
    }

    public function removeMember(User $user): void
    {
        $this->members()->detach($user->id);
    }
}
