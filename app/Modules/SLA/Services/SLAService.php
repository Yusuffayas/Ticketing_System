<?php

namespace App\Modules\SLA\Services;

use App\Modules\SLA\Models\SLAPolicy;
use App\Modules\SLA\Models\TicketSLATracking;
use App\Modules\Tickets\Models\Ticket;
use Carbon\Carbon;

class SLAService
{
    /**
     * Start SLA tracking for a ticket.
     */
    public function startTracking(Ticket $ticket): ?TicketSLATracking
    {
        $policy = SLAPolicy::forPriority($ticket->priority)->first();

        if (!$policy) {
            return null;
        }

        $now = now();

        $tracking = TicketSLATracking::create([
            'ticket_id'        => $ticket->id,
            'sla_policy_id'    => $policy->id,
            'response_due_at'  => $this->calculateDueAt($policy->response_time_minutes, $now, $policy->business_hours_only),
            'resolution_due_at' => $this->calculateDueAt($policy->resolution_time_minutes, $now, $policy->business_hours_only),
        ]);

        $ticket->update(['sla_policy_id' => $policy->id]);

        return $tracking;
    }

    /**
     * Pause SLA tracking (e.g., when ticket is resolved/waiting).
     */
    public function pauseTracking(Ticket $ticket): void
    {
        $tracking = $ticket->slaTracking;
        if ($tracking && !$tracking->pause_started_at) {
            $tracking->update(['pause_started_at' => now()]);
        }
    }

    /**
     * Resume SLA tracking.
     */
    public function resumeTracking(Ticket $ticket): void
    {
        $tracking = $ticket->slaTracking;
        if ($tracking && $tracking->pause_started_at) {
            $pausedMinutes = $tracking->pause_started_at->diffInMinutes(now());
            $tracking->update([
                'total_paused_minutes' => $tracking->total_paused_minutes + $pausedMinutes,
                'pause_started_at'     => null,
                'resolution_due_at'    => $tracking->resolution_due_at->addMinutes($pausedMinutes),
            ]);
        }
    }

    /**
     * Record first response.
     */
    public function recordFirstResponse(Ticket $ticket): void
    {
        $tracking = $ticket->slaTracking;
        if ($tracking && !$tracking->first_response_at) {
            $tracking->update([
                'first_response_at' => now(),
                'response_breached' => now()->greaterThan($tracking->response_due_at),
            ]);
        }
    }

    /**
     * Check all tickets for SLA breaches.
     */
    public function checkBreaches(): int
    {
        $breachedCount = 0;
        $now = now();

        // Response breaches
        $responseBreaches = TicketSLATracking::where('response_breached', false)
            ->whereNull('first_response_at')
            ->where('response_due_at', '<', $now)
            ->get();

        foreach ($responseBreaches as $tracking) {
            $tracking->update(['response_breached' => true]);
            $breachedCount++;
        }

        // Resolution breaches
        $resolutionBreaches = TicketSLATracking::where('resolution_breached', false)
            ->whereNull('resolved_at')
            ->where('resolution_due_at', '<', $now)
            ->get();

        foreach ($resolutionBreaches as $tracking) {
            $tracking->update(['resolution_breached' => true]);
            $breachedCount++;
        }

        return $breachedCount;
    }

    /**
     * Calculate due date, respecting business hours if enabled.
     */
    public function calculateDueAt(int $minutes, Carbon $start, bool $businessHoursOnly): Carbon
    {
        if (!$businessHoursOnly) {
            return $start->copy()->addMinutes($minutes);
        }

        // Business hours: Mon-Fri 09:00-18:00
        $due = $start->copy();
        $remaining = $minutes;

        while ($remaining > 0) {
            // If weekend, skip to Monday 09:00
            if ($due->isWeekend()) {
                $due = $due->next(Carbon::MONDAY)->setTime(9, 0);
                continue;
            }

            // If before business hours, fast forward to 09:00
            if ($due->hour < 9) {
                $due->setTime(9, 0);
            }

            // If after business hours, fast forward to next business day 09:00
            if ($due->hour >= 18) {
                $due->addDay()->setTime(9, 0);
                if ($due->isWeekend()) {
                    $due = $due->next(Carbon::MONDAY)->setTime(9, 0);
                }
                continue;
            }

            // Available minutes until end of business day
            $endOfDay = $due->copy()->setTime(18, 0);
            $availableMinutes = $due->diffInMinutes($endOfDay);

            if ($remaining <= $availableMinutes) {
                $due->addMinutes($remaining);
                $remaining = 0;
            } else {
                $remaining -= $availableMinutes;
                $due->addDay()->setTime(9, 0);
                if ($due->isWeekend()) {
                    $due = $due->next(Carbon::MONDAY)->setTime(9, 0);
                }
            }
        }

        return $due;
    }

    /**
     * Get SLA breach count.
     */
    public function getBreachedCount(): int
    {
        return TicketSLATracking::breached()
            ->whereHas('ticket', fn($q) => $q->whereNotIn('status', ['closed', 'cancelled']))
            ->count();
    }
}
