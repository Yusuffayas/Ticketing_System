<?php

namespace App\Modules\Notes\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Notes\Models\TicketNote;
use App\Modules\Tickets\Models\Ticket;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Store a new note for a ticket.
     */
    public function store(Request $request, Ticket $ticket)
    {
        $request->validate([
            'content' => 'required|string',
            'type'    => 'required|in:customer_visible,internal',
        ]);

        // Users (non-admin) can only create customer visible notes
        if (!$request->user()->isAdmin() && $request->type === 'internal') {
            abort(403, 'You cannot create internal notes.');
        }

        TicketNote::create([
            'ticket_id' => $ticket->id,
            'user_id'   => $request->user()->id,
            'content'   => $request->content,
            'type'      => $request->type,
        ]);

        return back()->with('success', 'Note added successfully.');
    }

    /**
     * Update a note (within 30 min window).
     */
    public function update(Request $request, TicketNote $note)
    {
        if (!$note->isEditableBy($request->user())) {
            return back()->with('error', 'This note can no longer be edited.');
        }

        $request->validate(['content' => 'required|string']);

        $note->update([
            'content'   => $request->content,
            'is_edited' => true,
            'edited_at' => now(),
        ]);

        return back()->with('success', 'Note updated.');
    }

    /**
     * Soft-delete a note (Admin+).
     */
    public function destroy(TicketNote $note)
    {
        $note->delete();
        return back()->with('success', 'Note deleted.');
    }
}
