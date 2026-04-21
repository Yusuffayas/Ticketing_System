<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Models\User;
use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Models\UserGroup;
use App\Modules\Auth\Services\UserService;
use App\Modules\Auth\Requests\CreateUserRequest;
use App\Modules\Auth\Requests\UpdateUserRequest;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $users = $this->userService->list(
            $request->only(['search', 'is_active', 'role_id']),
            $request->get('per_page', 25)
        );
        $roles = Role::orderBy('level', 'desc')->get();

        return view('auth::users.index', compact('users', 'roles'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $roles = Role::orderBy('level', 'desc')->get();
        $groups = UserGroup::orderBy('name')->get();

        return view('auth::users.create', compact('roles', 'groups'));
    }

    /**
     * Store a newly created user.
     */
    public function store(CreateUserRequest $request)
    {
        $user = $this->userService->create($request->validated());

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$user->name}' created successfully.");
    }

    /**
     * Show the form for editing a user.
     */
    public function edit(User $user)
    {
        $user->load('roles', 'groups');
        $roles = Role::orderBy('level', 'desc')->get();
        $groups = UserGroup::orderBy('name')->get();

        return view('auth::users.edit', compact('user', 'roles', 'groups'));
    }

    /**
     * Update the specified user.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $this->userService->update($user, $request->validated());

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$user->name}' updated successfully.");
    }

    /**
     * Delete the specified user.
     */
    public function destroy(User $user)
    {
        if ($user->isUltraSuperAdmin()) {
            return back()->with('error', 'Cannot delete Ultra Super Admin.');
        }

        $this->userService->delete($user);

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$user->name}' deleted.");
    }

    /**
     * Toggle user active status.
     */
    public function toggleActive(User $user)
    {
        $this->userService->toggleActive($user);
        $status = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "User '{$user->name}' {$status}.");
    }
}
