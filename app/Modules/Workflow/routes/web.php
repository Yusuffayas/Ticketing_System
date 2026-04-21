<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Workflow\Services\WorkflowEngine;
use App\Modules\Workflow\Services\AssignmentService;
use App\Modules\Tickets\Models\Ticket;
use App\Modules\Auth\Models\User;

Route::middleware('auth')->group(function () {
    // Status transition
    Route::post('/tickets/{ticket}/transition', function (\Illuminate\Http\Request $request, Ticket $ticket) {
        $request->validate([
            'status' => 'required|string',
            'reason' => 'nullable|string',
        ]);

        $engine = app(WorkflowEngine::class);
        $engine->transition($ticket, $request->status, $request->user(), $request->reason);

        return back()->with('success', "Ticket status updated to '{$request->status}'.");
    })->name('tickets.transition');

    // Assignment
    Route::post('/tickets/{ticket}/assign', function (\Illuminate\Http\Request $request, Ticket $ticket) {
        $request->validate([
            'assigned_to_user_id' => 'required|exists:users,id',
        ]);

        $assignee = User::findOrFail($request->assigned_to_user_id);
        $service = app(AssignmentService::class);
        $service->assignToUser($ticket, $assignee, $request->user());

        return back()->with('success', "Ticket assigned to {$assignee->name}.");
    })->name('tickets.assign');
});
