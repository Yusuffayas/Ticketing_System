@extends('layouts.app')

@section('page-header')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-sn-h1 text-sn-text-primary">User Management</h1>
        <p class="text-sn-meta text-sn-text-secondary mt-0.5">Manage system users, roles, and access</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="sn-btn-primary">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        New User
    </a>
</div>
@endsection

@section('content')
<div class="sn-card">
    {{-- Filters --}}
    <div class="flex items-center gap-4 mb-4 pb-4 border-b border-sn-border">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-1 items-center gap-3">
            <div class="relative flex-1 max-w-sm">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search users..."
                       class="sn-input pl-10 py-1.5 text-sm">
            </div>
            <select name="role_id" class="sn-input py-1.5 text-sm w-40">
                <option value="">All Roles</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ request('role_id') == $role->id ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
            <select name="is_active" class="sn-input py-1.5 text-sm w-32">
                <option value="">All Status</option>
                <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
            </select>
            <button type="submit" class="sn-btn-secondary sn-btn-sm">Filter</button>
        </form>
    </div>

    {{-- Users Table --}}
    <div class="overflow-x-auto">
        <table class="sn-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Last Login</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <img src="{{ $user->avatar_url }}" class="w-8 h-8 rounded-full" alt="">
                            <span class="font-medium text-sn-text-primary">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="text-sn-text-secondary">{{ $user->email }}</td>
                    <td>
                        @foreach($user->roles as $role)
                            <span class="sn-badge bg-sn-accent-light text-sn-primary">{{ $role->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        @if($user->is_active)
                            <span class="sn-badge sn-badge-resolved">Active</span>
                        @else
                            <span class="sn-badge sn-badge-closed">Inactive</span>
                        @endif
                    </td>
                    <td class="text-sn-text-secondary text-sn-meta">
                        {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}
                    </td>
                    <td class="text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('admin.users.edit', $user) }}" class="sn-btn-icon" title="Edit">
                                <svg class="w-4 h-4 text-sn-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}" class="inline">
                                @csrf
                                <button type="submit" class="sn-btn-icon" title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}">
                                    @if($user->is_active)
                                        <svg class="w-4 h-4 text-sn-warning" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                    @else
                                        <svg class="w-4 h-4 text-sn-success" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @endif
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this user?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="sn-btn-icon" title="Delete">
                                    <svg class="w-4 h-4 text-sn-error" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-8 text-sn-text-secondary">
                        No users found. <a href="{{ route('admin.users.create') }}" class="text-sn-primary hover:underline">Create one</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4 pt-4 border-t border-sn-border">
        {{ $users->withQueryString()->links() }}
    </div>
</div>
@endsection
