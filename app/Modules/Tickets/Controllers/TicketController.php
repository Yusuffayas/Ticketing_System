<?php

namespace App\Modules\Tickets\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Tickets\Services\TicketService;
use App\Modules\Tickets\Models\Ticket;
use App\Modules\Tickets\Models\TicketCategory;
use App\Modules\Auth\Models\User;
use App\Modules\Auth\Models\UserGroup;
use App\Modules\Tickets\Requests\CreateTicketRequest;
use App\Modules\Tickets\Requests\UpdateTicketRequest;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(
        protected TicketService $ticketService
    ) {}

    /**
     * Display ticket listing.
     */
    public function index(Request $request)
    {
        $tickets = $this->ticketService->list(
            $request->only(['search', 'status', 'priority', 'type', 'assigned_to', 'category_id', 'sort_by', 'sort_dir']),
            $request->get('per_page', 25)
        );

        $categories = TicketCategory::active()->topLevel()->get();

        return view('tickets::index', compact('tickets', 'categories'));
    }

    /**
     * Show create ticket form.
     */
    public function create()
    {
        $categories = TicketCategory::active()->topLevel()->with('children')->get();
        $users = User::active()->orderBy('name')->get();
        $groups = UserGroup::orderBy('name')->get();

        return view('tickets::create', compact('categories', 'users', 'groups'));
    }

    /**
     * Store a new ticket.
     */
    public function store(CreateTicketRequest $request)
    {
        $ticket = $this->ticketService->create($request->validated(), $request->user());

        return redirect()->route('tickets.show', $ticket)
            ->with('success', "Ticket {$ticket->ticket_number} created successfully.");
    }

    /**
     * Show ticket detail.
     */
    public function show(Ticket $ticket)
    {
        $ticket->load([
            'creator', 'assignee', 'assignedGroup', 'category', 'subcategory',
            'attachments.uploader', 'watchers', 'statusHistory.changedBy',
            'assignments', 'slaTracking', 'notes.user',
        ]);

        $users = User::active()->orderBy('name')->get();
        $groups = UserGroup::orderBy('name')->get();

        return view('tickets::show', compact('ticket', 'users', 'groups'));
    }

    /**
     * Show edit ticket form.
     */
    public function edit(Ticket $ticket)
    {
        $categories = TicketCategory::active()->topLevel()->with('children')->get();
        $users = User::active()->orderBy('name')->get();
        $groups = UserGroup::orderBy('name')->get();

        return view('tickets::edit', compact('ticket', 'categories', 'users', 'groups'));
    }

    /**
     * Update a ticket.
     */
    public function update(UpdateTicketRequest $request, Ticket $ticket)
    {
        $this->ticketService->update($ticket, $request->validated());

        return redirect()->route('tickets.show', $ticket)
            ->with('success', "Ticket {$ticket->ticket_number} updated.");
    }
}
