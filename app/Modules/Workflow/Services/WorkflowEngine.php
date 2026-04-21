<?php

namespace App\Modules\Workflow\Services;

use App\Modules\Tickets\Models\Ticket;
use App\Modules\Auth\Models\User;
use App\Modules\Workflow\Models\StatusHistory;
use Illuminate\Validation\ValidationException;

class WorkflowEngine
{
    /**
     * Allowed status transitions.
     */
    protected array $transitions = [
        'open'        => ['in_progress', 'closed'],
        'in_progress' => ['resolved', 'open'],
        'resolved'    => ['closed', 'in_progress'],
        'closed'      => [],
        'cancelled'   => [],
    ];

    /**
     * Transition a ticket to a new status.
     */
    public function transition(Ticket $ticket, string $newStatus, User $user, ?string $reason = null): Ticket
    {
        $currentStatus = $ticket->status;

        // Validate transition
        if (!$this->canTransition($currentStatus, $newStatus)) {
            throw ValidationException::withMessages([
                'status' => "Cannot transition from '{$currentStatus}' to '{$newStatus}'.",
            ]);
        }

        // Record history
        StatusHistory::create([
            'ticket_id'   => $ticket->id,
            'from_status' => $currentStatus,
            'to_status'   => $newStatus,
            'changed_by'  => $user->id,
            'reason'      => $reason,
        ]);

        // Update ticket
        $updateData = ['status' => $newStatus];

        if ($newStatus === 'resolved') {
            $updateData['resolved_at'] = now();
        }
        if ($newStatus === 'closed') {
            $updateData['closed_at'] = now();
        }

        $ticket->update($updateData);

        return $ticket->fresh();
    }

    /**
     * Check if a transition is allowed.
     */
    public function canTransition(string $from, string $to): bool
    {
        return in_array($to, $this->transitions[$from] ?? []);
    }

    /**
     * Get available transitions for a status.
     */
    public function availableTransitions(string $status): array
    {
        return $this->transitions[$status] ?? [];
    }
}
