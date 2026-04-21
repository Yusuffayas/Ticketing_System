<?php

namespace App\Modules\SLA\Models;

use App\Modules\Tickets\Models\Ticket;
use Illuminate\Database\Eloquent\Model;

class TicketSLATracking extends Model
{
    protected $table = 'ticket_sla_tracking';

    protected $fillable = [
        'ticket_id', 'sla_policy_id', 'response_due_at', 'resolution_due_at',
        'first_response_at', 'resolved_at', 'response_breached', 'resolution_breached',
        'pause_started_at', 'total_paused_minutes',
    ];

    protected function casts(): array
    {
        return [
            'response_due_at'    => 'datetime',
            'resolution_due_at'  => 'datetime',
            'first_response_at'  => 'datetime',
            'resolved_at'        => 'datetime',
            'pause_started_at'   => 'datetime',
            'response_breached'  => 'boolean',
            'resolution_breached' => 'boolean',
        ];
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function policy()
    {
        return $this->belongsTo(SLAPolicy::class, 'sla_policy_id');
    }

    public function scopeBreached($query)
    {
        return $query->where(function ($q) {
            $q->where('response_breached', true)
              ->orWhere('resolution_breached', true);
        });
    }
}
