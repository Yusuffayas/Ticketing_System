<?php

namespace App\Modules\Workflow\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Auth\Models\UserGroup;
use App\Modules\Tickets\Models\Ticket;
use Illuminate\Database\Eloquent\Model;

class TicketAssignment extends Model
{
    protected $fillable = ['ticket_id', 'assigned_to_user_id', 'assigned_to_group_id', 'assigned_by', 'note'];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function group()
    {
        return $this->belongsTo(UserGroup::class, 'assigned_to_group_id');
    }

    public function assigner()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
