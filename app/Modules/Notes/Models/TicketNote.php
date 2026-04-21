<?php

namespace App\Modules\Notes\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Tickets\Models\Ticket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class TicketNote extends Model
{
    use SoftDeletes;

    protected $fillable = ['uuid', 'ticket_id', 'user_id', 'content', 'type', 'is_edited', 'edited_at'];

    protected function casts(): array
    {
        return [
            'is_edited' => 'boolean',
            'edited_at' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($note) {
            if (empty($note->uuid)) {
                $note->uuid = Str::uuid()->toString();
            }
        });
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if note is editable (within 30 min window by same user).
     */
    public function isEditableBy(User $user): bool
    {
        return $this->user_id === $user->id
            && $this->created_at->diffInMinutes(now()) <= 30;
    }

    public function scopeCustomerVisible($query)
    {
        return $query->where('type', 'customer_visible');
    }

    public function scopeInternal($query)
    {
        return $query->where('type', 'internal');
    }
}
