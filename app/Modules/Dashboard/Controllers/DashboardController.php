<?php

namespace App\Modules\Dashboard\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Tickets\Models\Ticket;
use App\Modules\Tickets\Services\TicketService;
use App\Modules\SLA\Services\SLAService;
use App\Modules\SLA\Models\TicketSLATracking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected TicketService $ticketService,
        protected SLAService $slaService
    ) {}

    /**
     * Show the main dashboard.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        // Stats
        $stats = $this->ticketService->getStats($isAdmin ? null : $user->id);
        $stats['sla_breached'] = $this->slaService->getBreachedCount();

        // My Assigned Tickets
        $myTickets = Ticket::with(['creator', 'category'])
            ->where('assigned_to_user_id', $user->id)
            ->whereNotIn('status', ['closed', 'cancelled'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Recent tickets
        $recentTickets = Ticket::with(['creator', 'assignee'])
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        // Chart data
        $ticketsByStatus = Ticket::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $ticketsByPriority = Ticket::selectRaw('priority, COUNT(*) as count')
            ->groupBy('priority')
            ->pluck('count', 'priority')
            ->toArray();

        // Volume: last 30 days
        $volumeData = Ticket::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        return view('dashboard::index', compact(
            'stats', 'myTickets', 'recentTickets',
            'ticketsByStatus', 'ticketsByPriority', 'volumeData'
        ));
    }

    /**
     * Get widget data via API.
     */
    public function widgetData(Request $request, string $slug)
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $data = match($slug) {
            'open-tickets' => ['value' => Ticket::open()->count(), 'label' => 'Open Tickets'],
            'in-progress'  => ['value' => Ticket::inProgress()->count(), 'label' => 'In Progress'],
            'resolved-today' => [
                'value' => Ticket::resolved()->whereDate('resolved_at', today())->count(),
                'label' => 'Resolved Today',
            ],
            'sla-breached' => [
                'value' => $this->slaService->getBreachedCount(),
                'label' => 'SLA Breached',
            ],
            default => ['value' => 0, 'label' => 'Unknown'],
        };

        return response()->json(['success' => true, 'data' => $data]);
    }
}
