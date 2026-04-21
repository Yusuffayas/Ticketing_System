<?php

namespace App\Modules\Tickets\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Auth\Models\UserGroup;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid', 'ticket_number', 'title', 'description', 'priority', 'status', 'type',
        'created_by', 'assigned_to_user_id', 'assigned_to_group_id',
        'category_id', 'subcategory_id', 'sla_policy_id',
        'due_at', 'resolved_at', 'closed_at', 'custom_fields', 'tenant_id',
    ];

    protected function casts(): array
    {
        return [
            'due_at'        => 'datetime',
            'resolved_at'   => 'datetime',
            'closed_at'     => 'datetime',
            'custom_fields' => 'array',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            if (empty($ticket->uuid)) {
                $ticket->uuid = Str::uuid()->toString();
            }
            if (empty($ticket->ticket_number)) {
                $ticket->ticket_number = static::generateTicketNumber();
            }
        });
    }

    /**
     * Generate ticket number: TKT-YYYYMMDD-XXXXX
     */
    public static function generateTicketNumber(): string
    {
        $date = now()->format('Ymd');
        $lastTicket = static::withTrashed()
            ->where('ticket_number', 'like', "TKT-{$date}-%")
            ->orderBy('ticket_number', 'desc')
            ->first();

        if ($lastTicket) {
            $lastSeq = (int) substr($lastTicket->ticket_number, -5);
            $nextSeq = $lastSeq + 1;
        } else {
            $nextSeq = 1;
        }

        return sprintf("TKT-%s-%05d", $date, $nextSeq);
    }

    // ─── Relationships ─────────────────────────────────

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function assignedGroup()
    {
        return $this->belongsTo(UserGroup::class, 'assigned_to_group_id');
    }

    public function category()
    {
        return $this->belongsTo(TicketCategory::class, 'category_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(TicketCategory::class, 'subcategory_id');
    }

    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public function watchers()
    {
        return $this->belongsToMany(User::class, 'ticket_watchers');
    }

    public function notes()
    {
        return $this->hasMany(\App\Modules\Notes\Models\TicketNote::class);
    }

    public function statusHistory()
    {
        return $this->hasMany(\App\Modules\Workflow\Models\StatusHistory::class);
    }

    public function assignments()
    {
        return $this->hasMany(\App\Modules\Workflow\Models\TicketAssignment::class);
    }

    public function slaTracking()
    {
        return $this->hasOne(\App\Modules\SLA\Models\TicketSLATracking::class);
    }

    // ─── Scopes ────────────────────────────────────────

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    public function scopeByPriority($query, string $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeAssignedTo($query, $userId)
    {
        return $query->where('assigned_to_user_id', $userId);
    }

    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('ticket_number', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%");
        });
    }

    // ─── Accessors ─────────────────────────────────────

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'open'        => 'blue',
            'in_progress' => 'orange',
            'resolved'    => 'green',
            'closed'      => 'gray',
            'cancelled'   => 'red',
            default       => 'gray',
        };
    }

    public function getPriorityColorAttribute(): string
    {
        return match($this->priority) {
            'low'      => 'gray',
            'medium'   => 'yellow',
            'high'     => 'orange',
            'critical' => 'red',
            default    => 'gray',
        };
    }
}
