@extends('layouts.app')

@section('page-header')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-sn-h1 text-sn-text-primary">Tickets</h1>
        <p class="text-sn-meta text-sn-text-secondary mt-0.5">Manage all service desk tickets</p>
    </div>
    <a href="{{ route('tickets.create') }}" class="sn-btn-primary">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        New Ticket
    </a>
</div>
@endsection

@section('content')
<div class="sn-card">
    {{-- Filters --}}
    <div class="flex flex-wrap items-center gap-3 mb-4 pb-4 border-b border-sn-border">
        <form method="GET" action="{{ route('tickets.index') }}" class="flex flex-wrap flex-1 items-center gap-3">
            <div class="relative flex-1 min-w-[200px] max-w-sm">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search tickets..."
                       class="sn-input pl-10 py-1.5 text-sm">
            </div>
            <select name="status" class="sn-input py-1.5 text-sm w-36">
                <option value="">All Status</option>
                @foreach(['open','in_progress','resolved','closed','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
            <select name="priority" class="sn-input py-1.5 text-sm w-32">
                <option value="">All Priority</option>
                @foreach(['low','medium','high','critical'] as $p)
                    <option value="{{ $p }}" {{ request('priority') == $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                @endforeach
            </select>
            <select name="type" class="sn-input py-1.5 text-sm w-32">
                <option value="">All Types</option>
                @foreach(['incident','request','problem','change'] as $t)
                    <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                @endforeach
            </select>
            <button type="submit" class="sn-btn-secondary sn-btn-sm">Filter</button>
            @if(request()->hasAny(['search','status','priority','type']))
                <a href="{{ route('tickets.index') }}" class="text-sm text-sn-primary hover:underline">Clear</a>
            @endif
        </form>
    </div>

    {{-- Tickets Table --}}
    <div class="overflow-x-auto">
        <table class="sn-table">
            <thead>
                <tr>
                    <th>Ticket #</th>
                    <th>Title</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Assigned To</th>
                    <th>Created By</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                <tr class="cursor-pointer" onclick="window.location='{{ route('tickets.show', $ticket) }}'">
                    <td>
                        <span class="font-mono text-sn-primary font-semibold text-sm">{{ $ticket->ticket_number }}</span>
                    </td>
                    <td>
                        <p class="font-medium text-sn-text-primary max-w-xs truncate">{{ $ticket->title }}</p>
                        <p class="text-sn-meta text-sn-text-secondary">{{ ucfirst($ticket->type) }}</p>
                    </td>
                    <td>
                        <div class="flex items-center">
                            <span class="sn-priority-dot sn-priority-{{ $ticket->priority }}"></span>
                            <span class="text-sm">{{ ucfirst($ticket->priority) }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="sn-badge sn-badge-{{ str_replace('_','-',$ticket->status) }}">
                            {{ ucfirst(str_replace('_',' ',$ticket->status)) }}
                        </span>
                    </td>
                    <td>
                        @if($ticket->assignee)
                            <div class="flex items-center gap-2">
                                <img src="{{ $ticket->assignee->avatar_url }}" class="w-6 h-6 rounded-full" alt="">
                                <span class="text-sm">{{ $ticket->assignee->name }}</span>
                            </div>
                        @elseif($ticket->assignedGroup)
                            <span class="text-sm text-sn-text-secondary">{{ $ticket->assignedGroup->name }}</span>
                        @else
                            <span class="text-sm text-sn-text-secondary italic">Unassigned</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            <img src="{{ $ticket->creator->avatar_url }}" class="w-6 h-6 rounded-full" alt="">
                            <span class="text-sm">{{ $ticket->creator->name }}</span>
                        </div>
                    </td>
                    <td class="text-sn-meta text-sn-text-secondary whitespace-nowrap">
                        {{ $ticket->created_at->diffForHumans() }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-12">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                        </svg>
                        <p class="text-sn-text-secondary">No tickets found.</p>
                        <a href="{{ route('tickets.create') }}" class="text-sn-primary hover:underline text-sm mt-1 inline-block">Create your first ticket</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 pt-4 border-t border-sn-border">
        {{ $tickets->withQueryString()->links() }}
    </div>
</div>
@endsection
