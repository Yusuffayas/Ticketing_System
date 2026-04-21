<?php

namespace App\Modules\Tickets\Services;

use App\Modules\Tickets\Models\Ticket;
use App\Modules\Auth\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TicketService
{
    /**
     * Get filtered, paginated ticket list.
     */
    public function list(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = Ticket::with(['creator', 'assignee', 'assignedGroup', 'category', 'slaTracking']);

        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (!empty($filters['assigned_to'])) {
            $query->where('assigned_to_user_id', $filters['assigned_to']);
        }

        if (!empty($filters['created_by'])) {
            $query->where('created_by', $filters['created_by']);
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        // Sort
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDir = $filters['sort_dir'] ?? 'desc';
        $query->orderBy($sortBy, $sortDir);

        return $query->paginate($perPage);
    }

    /**
     * Create a new ticket.
     */
    public function create(array $data, User $creator): Ticket
    {
        return DB::transaction(function () use ($data, $creator) {
            $ticket = Ticket::create([
                'title'               => $data['title'],
                'description'         => $data['description'] ?? null,
                'priority'            => $data['priority'] ?? 'medium',
                'type'                => $data['type'] ?? 'incident',
                'status'              => 'open',
                'created_by'          => $creator->id,
                'assigned_to_user_id' => $data['assigned_to_user_id'] ?? null,
                'assigned_to_group_id' => $data['assigned_to_group_id'] ?? null,
                'category_id'         => $data['category_id'] ?? null,
                'subcategory_id'      => $data['subcategory_id'] ?? null,
            ]);

            // Add creator as watcher
            $ticket->watchers()->attach($creator->id);

            return $ticket;
        });
    }

    /**
     * Update a ticket.
     */
    public function update(Ticket $ticket, array $data): Ticket
    {
        $ticket->update($data);
        return $ticket->fresh();
    }

    /**
     * Get dashboard stats.
     */
    public function getStats(?int $userId = null): array
    {
        $query = Ticket::query();

        if ($userId) {
            $query->where(function ($q) use ($userId) {
                $q->where('created_by', $userId)
                  ->orWhere('assigned_to_user_id', $userId);
            });
        }

        return [
            'total_open'        => (clone $query)->where('status', 'open')->count(),
            'total_in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'resolved_today'    => (clone $query)->where('status', 'resolved')
                                    ->whereDate('resolved_at', today())->count(),
            'total_tickets'     => (clone $query)->count(),
            'by_status'         => Ticket::selectRaw('status, COUNT(*) as count')
                                    ->groupBy('status')->pluck('count', 'status')->toArray(),
            'by_priority'       => Ticket::selectRaw('priority, COUNT(*) as count')
                                    ->groupBy('priority')->pluck('count', 'priority')->toArray(),
        ];
    }
}
