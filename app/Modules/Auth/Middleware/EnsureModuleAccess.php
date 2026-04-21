<?php

namespace App\Modules\Auth\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Core\ModuleRegistry;

class EnsureModuleAccess
{
    /**
     * Handle an incoming request.
     * Usage: middleware('module.access:Tickets')
     */
    public function handle(Request $request, Closure $next, string $moduleName)
    {
        $module = ModuleRegistry::get($moduleName);

        if (!$module || !$module->isEnabled()) {
            abort(404, "Module '{$moduleName}' is not available.");
        }

        return $next($request);
    }
}
