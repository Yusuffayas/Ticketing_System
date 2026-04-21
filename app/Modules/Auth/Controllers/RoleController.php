<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Display a listing of roles.
     */
    public function index()
    {
        $roles = Role::withCount('users', 'permissions')
            ->orderBy('level', 'desc')
            ->get();

        return view('auth::roles.index', compact('roles'));
    }

    /**
     * Show permissions matrix for all roles.
     */
    public function permissionsMatrix()
    {
        $roles = Role::with('permissions')->orderBy('level', 'desc')->get();
        $permissions = Permission::orderBy('module')->orderBy('name')->get();
        $modules = $permissions->groupBy('module');

        return view('auth::roles.permissions-matrix', compact('roles', 'permissions', 'modules'));
    }

    /**
     * Update permissions for a role via AJAX.
     */
    public function updatePermissions(Request $request, Role $role)
    {
        $request->validate([
            'permissions'   => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->permissions()->sync($request->get('permissions', []));

        return response()->json([
            'success' => true,
            'message' => "Permissions updated for role '{$role->name}'.",
        ]);
    }

    /**
     * Store a newly created role.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'required|string|max:255|unique:roles',
            'description' => 'nullable|string',
            'level'       => 'required|integer|min:0|max:100',
        ]);

        $role = Role::create($request->only(['name', 'slug', 'description', 'level']));

        return redirect()->route('admin.roles.index')
            ->with('success', "Role '{$role->name}' created successfully.");
    }

    /**
     * Update the specified role.
     */
    public function update(Request $request, Role $role)
    {
        if ($role->is_system) {
            return back()->with('error', 'System roles cannot be modified.');
        }

        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'level'       => 'required|integer|min:0|max:100',
        ]);

        $role->update($request->only(['name', 'description', 'level']));

        return redirect()->route('admin.roles.index')
            ->with('success', "Role '{$role->name}' updated.");
    }

    /**
     * Delete the specified role.
     */
    public function destroy(Role $role)
    {
        if ($role->is_system) {
            return back()->with('error', 'System roles cannot be deleted.');
        }

        if ($role->users()->count() > 0) {
            return back()->with('error', 'Cannot delete role that has assigned users.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', "Role deleted.");
    }
}
