<?php

namespace App\Modules\Auth\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Core\PermissionManager;

class EnsurePermission
{
    public function __construct(
        protected PermissionManager $permissionManager
    ) {}

    /**
     * Handle an incoming request.
     * Usage: middleware('permission:tickets.view')
     */
    public function handle(Request $request, Closure $next, string $permission)
    {
        $user = $request->user();

        if (!$user) {
            return redirect('/login');
        }

        if (!$this->permissionManager->can($user, $permission)) {
            abort(403, 'You do not have permission to access this resource.');
        }

        return $next($request);
    }
}
