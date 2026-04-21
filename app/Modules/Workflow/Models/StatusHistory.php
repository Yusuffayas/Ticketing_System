<?php

namespace App\Modules\Workflow\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Tickets\Models\Ticket;
use Illuminate\Database\Eloquent\Model;

class StatusHistory extends Model
{
    protected $table = 'ticket_status_history';

    protected $fillable = ['ticket_id', 'from_status', 'to_status', 'changed_by', 'reason'];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
