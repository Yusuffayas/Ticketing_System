<?php

namespace App\Modules\Auth\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRoleLevel
{
    /**
     * Handle an incoming request.
     * Usage: middleware('role.level:40') means Admin or above.
     */
    public function handle(Request $request, Closure $next, int $level)
    {
        $user = $request->user();

        if (!$user) {
            return redirect('/login');
        }

        if (!$user->hasMinimumLevel($level)) {
            abort(403, 'You do not have sufficient role level to access this resource.');
        }

        return $next($request);
    }
}
