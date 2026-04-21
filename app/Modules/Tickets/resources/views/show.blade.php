@extends('layouts.app')

@section('page-header')
<div class="flex items-center justify-between">
    <div class="flex items-center gap-3">
        <a href="{{ route('tickets.index') }}" class="text-sn-text-secondary hover:text-sn-text-primary transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-sn-h1 text-sn-text-primary">{{ $ticket->ticket_number }}</h1>
                <span class="sn-badge sn-badge-{{ str_replace('_','-',$ticket->status) }}">
                    {{ ucfirst(str_replace('_',' ',$ticket->status)) }}
                </span>
            </div>
            <p class="text-sn-meta text-sn-text-secondary mt-0.5">{{ $ticket->title }}</p>
        </div>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('tickets.edit', $ticket) }}" class="sn-btn-secondary sn-btn-sm">
            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="ticketDetail()">
    {{-- ═══ LEFT: MAIN CONTENT ═══ --}}
    <div class="lg:col-span-2 space-y-6">
        {{-- Ticket Info Card --}}
        <div class="sn-card">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5 pb-5 border-b border-sn-border">
                <div>
                    <p class="sn-label">Type</p>
                    <p class="text-sm font-medium text-sn-text-primary">{{ ucfirst($ticket->type) }}</p>
                </div>
                <div>
                    <p class="sn-label">Priority</p>
                    <div class="flex items-center">
                        <span class="sn-priority-dot sn-priority-{{ $ticket->priority }}"></span>
                        <span class="text-sm font-medium">{{ ucfirst($ticket->priority) }}</span>
                    </div>
                </div>
                <div>
                    <p class="sn-label">Category</p>
                    <p class="text-sm text-sn-text-primary">{{ $ticket->category?->name ?? '—' }}</p>
                </div>
                <div>
                    <p class="sn-label">Created</p>
                    <p class="text-sm text-sn-text-primary">{{ $ticket->created_at->format('M d, Y H:i') }}</p>
                </div>
            </div>

            <h3 class="text-sn-h2 text-sn-text-primary mb-2">Description</h3>
            <div class="prose prose-sm max-w-none text-sn-text-primary">
                {!! nl2br(e($ticket->description ?? 'No description provided.')) !!}
            </div>
        </div>

        {{-- Status Workflow Chevrons --}}
        <div class="sn-card">
            <h3 class="text-sn-h2 text-sn-text-primary mb-3">Workflow Progress</h3>
            @php
                $statuses = ['open', 'in_progress', 'resolved', 'closed'];
                $currentIdx = array_search($ticket->status, $statuses);
                if ($currentIdx === false) $currentIdx = 0;
            @endphp
            <div class="sn-chevron-flow">
                @foreach($statuses as $idx => $s)
                    <div class="sn-chevron flex-1 py-3 {{ $idx < $currentIdx ? 'sn-chevron-completed' : ($idx == $currentIdx ? 'sn-chevron-active' : 'sn-chevron-pending') }}">
                        {{ ucfirst(str_replace('_', ' ', $s)) }}
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Tabs: Notes / Attachments / History --}}
        <div class="sn-card" x-data="{ activeTab: 'notes' }">
            <div class="flex border-b border-sn-border -mx-5 px-5 mb-4">
                <button @click="activeTab = 'notes'" :class="activeTab === 'notes' ? 'border-sn-primary text-sn-primary' : 'border-transparent text-sn-text-secondary'"
                        class="px-4 py-2.5 text-sm font-semibold border-b-2 transition-colors -mb-px">
                    Notes ({{ $ticket->notes->count() }})
                </button>
                <button @click="activeTab = 'attachments'" :class="activeTab === 'attachments' ? 'border-sn-primary text-sn-primary' : 'border-transparent text-sn-text-secondary'"
                        class="px-4 py-2.5 text-sm font-semibold border-b-2 transition-colors -mb-px">
                    Attachments ({{ $ticket->attachments->count() }})
                </button>
                <button @click="activeTab = 'history'" :class="activeTab === 'history' ? 'border-sn-primary text-sn-primary' : 'border-transparent text-sn-text-secondary'"
                        class="px-4 py-2.5 text-sm font-semibold border-b-2 transition-colors -mb-px">
                    History ({{ $ticket->statusHistory->count() }})
                </button>
            </div>

            {{-- Notes Tab --}}
            <div x-show="activeTab === 'notes'">
                {{-- Add Note Form --}}
                <form method="POST" action="{{ route('tickets.notes.store', $ticket) }}" class="mb-4 pb-4 border-b border-sn-border">
                    @csrf
                    <textarea name="content" rows="3" class="sn-input mb-2" placeholder="Add a note..." required></textarea>
                    <div class="flex items-center justify-between">
                        @if(auth()->user()->isAdmin())
                        <select name="type" class="sn-input w-48 text-sm">
                            <option value="customer_visible">Customer Visible</option>
                            <option value="internal">Internal Note</option>
                        </select>
                        @else
                        <input type="hidden" name="type" value="customer_visible">
                        <div></div>
                        @endif
                        <button type="submit" class="sn-btn-primary sn-btn-sm">Add Note</button>
                    </div>
                </form>

                {{-- Notes List --}}
                @forelse($ticket->notes->sortByDesc('created_at') as $note)
                <div class="flex gap-3 py-3 {{ !$loop->last ? 'border-b border-sn-border' : '' }}">
                    <img src="{{ $note->user->avatar_url }}" class="w-8 h-8 rounded-full flex-shrink-0" alt="">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-sm font-semibold text-sn-text-primary">{{ $note->user->name }}</span>
                            <span class="text-sn-meta text-sn-text-secondary">{{ $note->created_at->diffForHumans() }}</span>
                            <span class="sn-badge {{ $note->type === 'internal' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800' }} text-[10px]">
                                {{ $note->type === 'internal' ? 'Internal' : 'Customer' }}
                            </span>
                        </div>
                        <p class="text-sm text-sn-text-primary">{{ $note->content }}</p>
                    </div>
                </div>
                @empty
                <p class="text-center text-sn-text-secondary py-4">No notes yet.</p>
                @endforelse
            </div>

            {{-- Attachments Tab --}}
            <div x-show="activeTab === 'attachments'" style="display: none;">
                @forelse($ticket->attachments as $attachment)
                <div class="flex items-center justify-between py-2 {{ !$loop->last ? 'border-b border-sn-border' : '' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-sn-text-primary">{{ $attachment->filename }}</p>
                            <p class="text-sn-meta text-sn-text-secondary">{{ $attachment->size_formatted }} · {{ $attachment->uploader->name }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-center text-sn-text-secondary py-4">No attachments.</p>
                @endforelse
            </div>

            {{-- History Tab --}}
            <div x-show="activeTab === 'history'" style="display: none;">
                @forelse($ticket->statusHistory->sortByDesc('created_at') as $history)
                <div class="flex items-start gap-3 py-2 {{ !$loop->last ? 'border-b border-sn-border' : '' }}">
                    <div class="w-2 h-2 bg-sn-primary rounded-full mt-2 flex-shrink-0"></div>
                    <div>
                        <p class="text-sm text-sn-text-primary">
                            <strong>{{ $history->changedBy?->name ?? 'System' }}</strong> changed status from
                            <span class="sn-badge sn-badge-{{ str_replace('_','-',$history->from_status) }} text-[10px]">{{ ucfirst(str_replace('_',' ',$history->from_status)) }}</span>
                            to
                            <span class="sn-badge sn-badge-{{ str_replace('_','-',$history->to_status) }} text-[10px]">{{ ucfirst(str_replace('_',' ',$history->to_status)) }}</span>
                        </p>
                        @if($history->reason)
                            <p class="text-sn-meta text-sn-text-secondary mt-0.5">{{ $history->reason }}</p>
                        @endif
                        <p class="text-sn-meta text-sn-text-secondary">{{ $history->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <p class="text-center text-sn-text-secondary py-4">No status changes recorded.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ═══ RIGHT: SIDEBAR PANEL ═══ --}}
    <div class="space-y-6">
        {{-- Assignment Card --}}
        <div class="sn-card">
            <h3 class="text-sn-h2 text-sn-text-primary mb-3">Assignment</h3>
            <div class="space-y-3">
                <div>
                    <p class="sn-label">Assigned To</p>
                    @if($ticket->assignee)
                        <div class="flex items-center gap-2 mt-1">
                            <img src="{{ $ticket->assignee->avatar_url }}" class="w-7 h-7 rounded-full" alt="">
                            <span class="text-sm font-medium">{{ $ticket->assignee->name }}</span>
                        </div>
                    @else
                        <p class="text-sm text-sn-text-secondary italic">Unassigned</p>
                    @endif
                </div>
                <div>
                    <p class="sn-label">Group</p>
                    <p class="text-sm text-sn-text-primary">{{ $ticket->assignedGroup?->name ?? '—' }}</p>
                </div>
                <div>
                    <p class="sn-label">Created By</p>
                    <div class="flex items-center gap-2 mt-1">
                        <img src="{{ $ticket->creator->avatar_url }}" class="w-7 h-7 rounded-full" alt="">
                        <span class="text-sm">{{ $ticket->creator->name }}</span>
                    </div>
                </div>
            </div>

            @if(auth()->user()->isAdmin())
            <div class="mt-4 pt-4 border-t border-sn-border">
                <form method="POST" action="{{ route('tickets.assign', $ticket) }}">
                    @csrf
                    <select name="assigned_to_user_id" class="sn-input text-sm mb-2">
                        <option value="">Reassign to...</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ $ticket->assigned_to_user_id == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="sn-btn-secondary sn-btn-sm w-full">Reassign</button>
                </form>
            </div>
            @endif
        </div>

        {{-- SLA Card --}}
        @if($ticket->slaTracking)
        <div class="sn-card">
            <h3 class="text-sn-h2 text-sn-text-primary mb-3">SLA Tracking</h3>
            @php
                $sla = $ticket->slaTracking;
                $responseRemaining = $sla->response_due_at ? now()->diffInMinutes($sla->response_due_at, false) : null;
                $resolutionRemaining = $sla->resolution_due_at ? now()->diffInMinutes($sla->resolution_due_at, false) : null;
            @endphp
            <div class="space-y-3">
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <p class="sn-label">Response SLA</p>
                        @if($sla->response_breached)
                            <span class="sn-badge bg-red-100 text-red-800 text-[10px]">Breached</span>
                        @elseif($sla->first_response_at)
                            <span class="sn-badge bg-green-100 text-green-800 text-[10px]">Met</span>
                        @endif
                    </div>
                    @if($sla->response_due_at && !$sla->first_response_at)
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            @php $pct = max(0, min(100, $responseRemaining > 0 ? (($responseRemaining / 60) / 8 * 100) : 0)); @endphp
                            <div class="h-2 rounded-full transition-all {{ $pct > 50 ? 'bg-sn-sla-healthy' : ($pct > 10 ? 'bg-sn-sla-risk' : 'bg-sn-sla-breached') }}"
                                 style="width: {{ $pct }}%"></div>
                        </div>
                        <p class="text-sn-meta text-sn-text-secondary mt-1">Due: {{ $sla->response_due_at->format('M d, H:i') }}</p>
                    @endif
                </div>
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <p class="sn-label">Resolution SLA</p>
                        @if($sla->resolution_breached)
                            <span class="sn-badge bg-red-100 text-red-800 text-[10px]">Breached</span>
                        @endif
                    </div>
                    @if($sla->resolution_due_at)
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            @php $pct2 = max(0, min(100, $resolutionRemaining > 0 ? (($resolutionRemaining / 60) / 24 * 100) : 0)); @endphp
                            <div class="h-2 rounded-full transition-all {{ $pct2 > 50 ? 'bg-sn-sla-healthy' : ($pct2 > 10 ? 'bg-sn-sla-risk' : 'bg-sn-sla-breached') }}"
                                 style="width: {{ $pct2 }}%"></div>
                        </div>
                        <p class="text-sn-meta text-sn-text-secondary mt-1">Due: {{ $sla->resolution_due_at->format('M d, H:i') }}</p>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- Status Transition --}}
        @if(auth()->user()->isAdmin() && !in_array($ticket->status, ['closed','cancelled']))
        <div class="sn-card">
            <h3 class="text-sn-h2 text-sn-text-primary mb-3">Change Status</h3>
            <form method="POST" action="{{ route('tickets.transition', $ticket) }}">
                @csrf
                <select name="status" class="sn-input text-sm mb-2" required>
                    <option value="">Select new status...</option>
                    @php
                        $transitions = [
                            'open' => ['in_progress', 'closed'],
                            'in_progress' => ['resolved', 'open'],
                            'resolved' => ['closed', 'in_progress'],
                        ];
                        $available = $transitions[$ticket->status] ?? [];
                    @endphp
                    @foreach($available as $nextStatus)
                        <option value="{{ $nextStatus }}">{{ ucfirst(str_replace('_',' ',$nextStatus)) }}</option>
                    @endforeach
                </select>
                <textarea name="reason" rows="2" class="sn-input text-sm mb-2" placeholder="Reason (optional)"></textarea>
                <button type="submit" class="sn-btn-primary sn-btn-sm w-full">Update Status</button>
            </form>
        </div>
        @endif

        {{-- Watchers --}}
        <div class="sn-card">
            <h3 class="text-sn-h2 text-sn-text-primary mb-3">Watchers ({{ $ticket->watchers->count() }})</h3>
            <div class="flex flex-wrap gap-1">
                @foreach($ticket->watchers as $watcher)
                <img src="{{ $watcher->avatar_url }}" class="w-7 h-7 rounded-full border-2 border-white" title="{{ $watcher->name }}">
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
function ticketDetail() {
    return {};
}
</script>
@endsection
