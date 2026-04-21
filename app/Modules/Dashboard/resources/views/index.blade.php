@extends('layouts.app')

@section('page-header')
<div>
    <h1 class="text-sn-h1 text-sn-text-primary">Dashboard</h1>
    <p class="text-sn-meta text-sn-text-secondary mt-0.5">Welcome back, {{ auth()->user()->name }}</p>
</div>
@endsection

@section('content')
{{-- ═══ STAT WIDGETS ═══ --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    {{-- Open Tickets --}}
    <div class="sn-stat-widget">
        <div class="flex items-center justify-between">
            <div>
                <p class="sn-stat-label">Open Tickets</p>
                <p class="sn-stat-value text-sn-primary">{{ $stats['total_open'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-sn-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- In Progress --}}
    <div class="sn-stat-widget">
        <div class="flex items-center justify-between">
            <div>
                <p class="sn-stat-label">In Progress</p>
                <p class="sn-stat-value text-sn-warning">{{ $stats['total_in_progress'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-sn-warning" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Resolved Today --}}
    <div class="sn-stat-widget">
        <div class="flex items-center justify-between">
            <div>
                <p class="sn-stat-label">Resolved Today</p>
                <p class="sn-stat-value text-sn-success">{{ $stats['resolved_today'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-sn-success" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- SLA Breached --}}
    <div class="sn-stat-widget {{ ($stats['sla_breached'] ?? 0) > 0 ? 'border-l-4 border-sn-error' : '' }}">
        <div class="flex items-center justify-between">
            <div>
                <p class="sn-stat-label">SLA Breached</p>
                <p class="sn-stat-value {{ ($stats['sla_breached'] ?? 0) > 0 ? 'text-sn-error' : 'text-sn-text-primary' }}">
                    {{ $stats['sla_breached'] ?? 0 }}
                </p>
            </div>
            <div class="w-12 h-12 {{ ($stats['sla_breached'] ?? 0) > 0 ? 'bg-red-50' : 'bg-gray-50' }} rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 {{ ($stats['sla_breached'] ?? 0) > 0 ? 'text-sn-error' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

{{-- ═══ CHARTS ROW ═══ --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
    {{-- Tickets by Status --}}
    <div class="sn-card">
        <h3 class="text-sn-h2 text-sn-text-primary mb-4">Tickets by Status</h3>
        <canvas id="statusChart" height="200"></canvas>
    </div>

    {{-- Tickets by Priority --}}
    <div class="sn-card">
        <h3 class="text-sn-h2 text-sn-text-primary mb-4">Tickets by Priority</h3>
        <canvas id="priorityChart" height="200"></canvas>
    </div>

    {{-- Ticket Volume (30 days) --}}
    <div class="sn-card">
        <h3 class="text-sn-h2 text-sn-text-primary mb-4">Ticket Volume (30 Days)</h3>
        <canvas id="volumeChart" height="200"></canvas>
    </div>
</div>

{{-- ═══ TABLES ROW ═══ --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    {{-- My Assigned Tickets --}}
    <div class="sn-card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sn-h2 text-sn-text-primary">My Assigned Tickets</h3>
            <a href="{{ route('tickets.index', ['assigned_to' => auth()->id()]) }}" class="text-sm text-sn-primary hover:underline">View All →</a>
        </div>
        <div class="space-y-0">
            @forelse($myTickets as $ticket)
            <a href="{{ route('tickets.show', $ticket) }}"
               class="flex items-center justify-between py-2.5 {{ !$loop->last ? 'border-b border-sn-border' : '' }} hover:bg-sn-bg-secondary -mx-2 px-2 rounded transition-colors">
                <div class="flex items-center gap-3">
                    <span class="sn-priority-dot sn-priority-{{ $ticket->priority }}"></span>
                    <div>
                        <p class="text-sm font-medium text-sn-text-primary">{{ Str::limit($ticket->title, 40) }}</p>
                        <p class="text-sn-meta text-sn-text-secondary">{{ $ticket->ticket_number }}</p>
                    </div>
                </div>
                <span class="sn-badge sn-badge-{{ str_replace('_','-',$ticket->status) }} text-[10px]">
                    {{ ucfirst(str_replace('_',' ',$ticket->status)) }}
                </span>
            </a>
            @empty
            <p class="text-center text-sn-text-secondary py-4">No tickets assigned to you.</p>
            @endforelse
        </div>
    </div>

    {{-- Recently Updated --}}
    <div class="sn-card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sn-h2 text-sn-text-primary">Recently Updated</h3>
            <a href="{{ route('tickets.index') }}" class="text-sm text-sn-primary hover:underline">View All →</a>
        </div>
        <div class="space-y-0">
            @forelse($recentTickets as $ticket)
            <a href="{{ route('tickets.show', $ticket) }}"
               class="flex items-center justify-between py-2.5 {{ !$loop->last ? 'border-b border-sn-border' : '' }} hover:bg-sn-bg-secondary -mx-2 px-2 rounded transition-colors">
                <div class="flex items-center gap-3">
                    <img src="{{ $ticket->creator->avatar_url }}" class="w-7 h-7 rounded-full" alt="">
                    <div>
                        <p class="text-sm font-medium text-sn-text-primary">{{ Str::limit($ticket->title, 40) }}</p>
                        <p class="text-sn-meta text-sn-text-secondary">{{ $ticket->ticket_number }} · {{ $ticket->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
                <span class="sn-badge sn-badge-{{ str_replace('_','-',$ticket->status) }} text-[10px]">
                    {{ ucfirst(str_replace('_',' ',$ticket->status)) }}
                </span>
            </a>
            @empty
            <p class="text-center text-sn-text-secondary py-4">No recent tickets.</p>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusData = @json($ticketsByStatus);
    const priorityData = @json($ticketsByPriority);
    const volumeData = @json($volumeData);

    // Status Chart (Donut)
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData).map(s => s.replace('_', ' ').replace(/^\w/, c => c.toUpperCase())),
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: ['#0057D9', '#F57C00', '#2E7D32', '#9E9E9E', '#C62828'],
                borderWidth: 0,
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { padding: 12, usePointStyle: true, font: { size: 11 } } }
            },
            cutout: '65%',
        }
    });

    // Priority Chart (Bar)
    new Chart(document.getElementById('priorityChart'), {
        type: 'bar',
        data: {
            labels: Object.keys(priorityData).map(p => p.replace(/^\w/, c => c.toUpperCase())),
            datasets: [{
                label: 'Tickets',
                data: Object.values(priorityData),
                backgroundColor: ['#9E9E9E', '#FFC107', '#F57C00', '#D32F2F'],
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } }, grid: { color: '#F2F4F7' } },
                x: { grid: { display: false }, ticks: { font: { size: 11 } } }
            }
        }
    });

    // Volume Chart (Line)
    const labels = Object.keys(volumeData).map(d => {
        const date = new Date(d);
        return date.toLocaleDateString('en', { month: 'short', day: 'numeric' });
    });
    new Chart(document.getElementById('volumeChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Tickets',
                data: Object.values(volumeData),
                borderColor: '#0057D9',
                backgroundColor: 'rgba(0, 87, 217, 0.08)',
                fill: true,
                tension: 0.4,
                pointRadius: 2,
                pointHoverRadius: 5,
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 10 } }, grid: { color: '#F2F4F7' } },
                x: { grid: { display: false }, ticks: { maxRotation: 45, font: { size: 9 } } }
            }
        }
    });
});
</script>
@endpush
@endsection
