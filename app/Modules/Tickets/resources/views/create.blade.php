@extends('layouts.app')

@section('page-header')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-sn-h1 text-sn-text-primary">Create New Ticket</h1>
        <p class="text-sn-meta text-sn-text-secondary mt-0.5">Submit a new service request or incident</p>
    </div>
    <a href="{{ route('tickets.index') }}" class="sn-btn-secondary">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to List
    </a>
</div>
@endsection

@section('content')
<form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data" class="max-w-4xl">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Form --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="sn-card">
                <h3 class="text-sn-h2 text-sn-text-primary mb-4">Ticket Details</h3>
                <div class="space-y-4">
                    <div>
                        <label for="title" class="sn-label">Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}"
                               class="sn-input @error('title') sn-input-error @enderror"
                               placeholder="Brief description of the issue" required>
                        @error('title') <p class="mt-1 text-xs text-sn-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="description" class="sn-label">Description</label>
                        <textarea name="description" id="description" rows="6"
                                  class="sn-input @error('description') sn-input-error @enderror"
                                  placeholder="Describe the issue in detail...">{{ old('description') }}</textarea>
                        @error('description') <p class="mt-1 text-xs text-sn-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Panel --}}
        <div class="space-y-6">
            <div class="sn-card">
                <h3 class="text-sn-h2 text-sn-text-primary mb-4">Classification</h3>
                <div class="space-y-4">
                    <div>
                        <label for="type" class="sn-label">Type</label>
                        <select name="type" id="type" class="sn-input">
                            <option value="incident" {{ old('type') == 'incident' ? 'selected' : '' }}>Incident</option>
                            <option value="request" {{ old('type') == 'request' ? 'selected' : '' }}>Service Request</option>
                            <option value="problem" {{ old('type') == 'problem' ? 'selected' : '' }}>Problem</option>
                            <option value="change" {{ old('type') == 'change' ? 'selected' : '' }}>Change Request</option>
                        </select>
                    </div>
                    <div>
                        <label for="priority" class="sn-label">Priority</label>
                        <select name="priority" id="priority" class="sn-input">
                            <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>🟢 Low</option>
                            <option value="medium" {{ old('priority','medium') == 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                            <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>🟠 High</option>
                            <option value="critical" {{ old('priority') == 'critical' ? 'selected' : '' }}>🔴 Critical</option>
                        </select>
                    </div>
                    <div>
                        <label for="category_id" class="sn-label">Category</label>
                        <select name="category_id" id="category_id" class="sn-input">
                            <option value="">Select category...</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            @if(auth()->user()->isAdmin())
            <div class="sn-card">
                <h3 class="text-sn-h2 text-sn-text-primary mb-4">Assignment</h3>
                <div class="space-y-4">
                    <div>
                        <label for="assigned_to_user_id" class="sn-label">Assign to User</label>
                        <select name="assigned_to_user_id" id="assigned_to_user_id" class="sn-input">
                            <option value="">Unassigned</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="assigned_to_group_id" class="sn-label">Assign to Group</label>
                        <select name="assigned_to_group_id" id="assigned_to_group_id" class="sn-input">
                            <option value="">No Group</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}">{{ $group->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            @endif

            <button type="submit" class="sn-btn-primary w-full py-2.5">
                Create Ticket
            </button>
        </div>
    </div>
</form>
@endsection
