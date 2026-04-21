<?php

namespace App\Modules\Tickets\Controllers;

use App\Http\Controllers\Controller;
use App\Core\ApiResponse;
use App\Modules\Tickets\Services\TicketService;
use App\Modules\Tickets\Models\Ticket;
use App\Modules\Tickets\Resources\TicketResource;
use App\Modules\Tickets\Resources\TicketCollection;
use App\Modules\Tickets\Requests\CreateTicketRequest;
use Illuminate\Http\Request;

class TicketApiController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected TicketService $ticketService
    ) {}

    /**
     * List all tickets (paginated and filtered).
     */
    public function index(Request $request)
    {
        $tickets = $this->ticketService->list(
            $request->all(),
            $request->get('per_page', 25)
        );

        return $this->success(new TicketCollection($tickets), 'Tickets retrieved successfully');
    }

    /**
     * Create a new ticket.
     */
    public function store(CreateTicketRequest $request)
    {
        $ticket = $this->ticketService->create($request->validated(), $request->user());
        
        $ticket->load(['creator', 'category']);

        return $this->success(new TicketResource($ticket), 'Ticket created successfully', 201);
    }

    /**
     * Get a specific ticket by UUID.
     */
    public function show($uuid)
    {
        $ticket = Ticket::where('uuid', $uuid)
            ->with(['creator', 'assignee', 'assignedGroup', 'category', 'notes.user'])
            ->first();

        if (!$ticket) {
            return $this->error('Ticket not found', 404);
        }

        return $this->success(new TicketResource($ticket), 'Ticket retrieved successfully');
    }
}
