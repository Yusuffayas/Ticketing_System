<?php

namespace App\Modules\Workflow\Services;

use App\Modules\Tickets\Models\Ticket;
use App\Modules\Auth\Models\User;
use App\Modules\Auth\Models\UserGroup;
use App\Modules\Workflow\Models\TicketAssignment;

class AssignmentService
{
    /**
     * Assign a ticket to a user.
     */
    public function assignToUser(Ticket $ticket, User $assignee, User $assignedBy, ?string $note = null): Ticket
    {
        TicketAssignment::create([
            'ticket_id'          => $ticket->id,
            'assigned_to_user_id' => $assignee->id,
            'assigned_by'        => $assignedBy->id,
            'note'               => $note,
        ]);

        $ticket->update(['assigned_to_user_id' => $assignee->id]);

        return $ticket->fresh();
    }

    /**
     * Assign a ticket to a group.
     */
    public function assignToGroup(Ticket $ticket, UserGroup $group, User $assignedBy, ?string $note = null): Ticket
    {
        TicketAssignment::create([
            'ticket_id'           => $ticket->id,
            'assigned_to_group_id' => $group->id,
            'assigned_by'         => $assignedBy->id,
            'note'                => $note,
        ]);

        $ticket->update(['assigned_to_group_id' => $group->id]);

        return $ticket->fresh();
    }
}
