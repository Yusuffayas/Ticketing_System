@extends('layouts.app')

@section('page-header')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-sn-h1 text-sn-text-primary">Create New User</h1>
        <p class="text-sn-meta text-sn-text-secondary mt-0.5">Add a new user to the system</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="sn-btn-secondary">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back
    </a>
</div>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.users.store') }}" class="max-w-3xl">
    @csrf

    <div class="sn-card mb-6">
        <h3 class="text-sn-h2 text-sn-text-primary mb-4">Account Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="name" class="sn-label">Full Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                       class="sn-input @error('name') sn-input-error @enderror" required>
                @error('name') <p class="mt-1 text-xs text-sn-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="sn-label">Email Address</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                       class="sn-input @error('email') sn-input-error @enderror" required>
                @error('email') <p class="mt-1 text-xs text-sn-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="sn-label">Password</label>
                <input type="password" name="password" id="password"
                       class="sn-input @error('password') sn-input-error @enderror" required>
                @error('password') <p class="mt-1 text-xs text-sn-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="sn-label">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="sn-input" required>
            </div>
        </div>

        <div class="flex items-center gap-6 mt-5">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked
                       class="rounded border-sn-border text-sn-primary focus:ring-sn-primary">
                <span class="text-sm text-sn-text-primary">Account Active</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="force_password_change" value="1" checked
                       class="rounded border-sn-border text-sn-primary focus:ring-sn-primary">
                <span class="text-sm text-sn-text-primary">Force password change on first login</span>
            </label>
        </div>
    </div>

    <div class="sn-card mb-6">
        <h3 class="text-sn-h2 text-sn-text-primary mb-4">Roles</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @foreach($roles as $role)
            <label class="flex items-center gap-3 p-3 rounded-md border border-sn-border hover:bg-sn-bg-secondary transition-colors cursor-pointer">
                <input type="checkbox" name="role_ids[]" value="{{ $role->id }}"
                       {{ in_array($role->id, old('role_ids', [])) ? 'checked' : '' }}
                       class="rounded border-sn-border text-sn-primary focus:ring-sn-primary">
                <div>
                    <p class="text-sm font-semibold text-sn-text-primary">{{ $role->name }}</p>
                    <p class="text-sn-meta text-sn-text-secondary">Level {{ $role->level }} · {{ $role->description }}</p>
                </div>
            </label>
            @endforeach
        </div>
    </div>

    @if($groups->count() > 0)
    <div class="sn-card mb-6">
        <h3 class="text-sn-h2 text-sn-text-primary mb-4">Groups</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @foreach($groups as $group)
            <label class="flex items-center gap-3 p-3 rounded-md border border-sn-border hover:bg-sn-bg-secondary transition-colors cursor-pointer">
                <input type="checkbox" name="group_ids[]" value="{{ $group->id }}"
                       class="rounded border-sn-border text-sn-primary focus:ring-sn-primary">
                <div>
                    <p class="text-sm font-semibold text-sn-text-primary">{{ $group->name }}</p>
                    <p class="text-sn-meta text-sn-text-secondary">{{ $group->description }}</p>
                </div>
            </label>
            @endforeach
        </div>
    </div>
    @endif

    <div class="flex items-center gap-3">
        <button type="submit" class="sn-btn-primary">Create User</button>
        <a href="{{ route('admin.users.index') }}" class="sn-btn-secondary">Cancel</a>
    </div>
</form>
@endsection
