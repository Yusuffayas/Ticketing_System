<?php

namespace App\Core;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Log;

class ModuleRegistry
{
    protected static array $modules = [];
    protected static bool $discovered = false;

    /**
     * Discover and register all modules in app/Modules/*.
     */
    public static function discover(): void
    {
        if (static::$discovered) {
            return;
        }

        $modulesPath = app_path('Modules');

        if (!File::isDirectory($modulesPath)) {
            return;
        }

        $directories = File::directories($modulesPath);

        foreach ($directories as $dir) {
            $moduleName = basename($dir);
            $moduleClass = "App\\Modules\\{$moduleName}\\{$moduleName}Module";

            if (!class_exists($moduleClass)) {
                Log::warning("Module class not found: {$moduleClass}");
                continue;
            }

            try {
                $module = app()->make($moduleClass);

                if (!$module instanceof ModuleInterface) {
                    Log::warning("Module {$moduleName} does not implement ModuleInterface");
                    continue;
                }

                if (!$module->isEnabled()) {
                    Log::info("Module {$moduleName} is disabled, skipping.");
                    continue;
                }

                static::register($module);
            } catch (\Throwable $e) {
                Log::error("Failed to register module {$moduleName}: " . $e->getMessage());
            }
        }

        static::$discovered = true;
    }

    /**
     * Register a single module: routes, views, migrations, boot.
     */
    public static function register(ModuleInterface $module): void
    {
        $name = $module->name();
        static::$modules[$name] = $module;

        // Register views
        if ($module instanceof BaseModule) {
            $viewsPath = $module->viewsPath();
            if (File::isDirectory($viewsPath)) {
                View::addNamespace($module->viewNamespace(), $viewsPath);
            }
        }

        // Register routes
        $routes = $module->routes();
        if (isset($routes['web'])) {
            Route::middleware('web')
                ->group($routes['web']);
        }
        if (isset($routes['api'])) {
            Route::prefix('api/v1')
                ->middleware('api')
                ->group($routes['api']);
        }

        // Register migrations
        $migrationsPath = $module->migrations();
        if (File::isDirectory($migrationsPath)) {
            app()->afterResolving('migrator', function ($migrator) use ($migrationsPath) {
                $migrator->path($migrationsPath);
            });
        }

        // Boot the module
        $module->boot();

        Log::info("Module registered: {$name} v{$module->version()}");
    }

    /**
     * Get all registered modules.
     */
    public static function all(): array
    {
        return static::$modules;
    }

    /**
     * Get a specific module by name.
     */
    public static function get(string $name): ?ModuleInterface
    {
        return static::$modules[$name] ?? null;
    }

    /**
     * Get all navigation items from all modules, grouped and sorted.
     */
    public static function navigationItems(): array
    {
        $items = [];

        foreach (static::$modules as $module) {
            foreach ($module->navigationItems() as $item) {
                $items[] = $item;
            }
        }

        // Sort by order
        usort($items, fn($a, $b) => ($a['order'] ?? 99) <=> ($b['order'] ?? 99));

        // Group by nav_group
        $grouped = [];
        foreach ($items as $item) {
            $group = $item['group'] ?? 'General';
            $grouped[$group][] = $item;
        }

        return $grouped;
    }

    /**
     * Get all dashboard widgets from all modules.
     */
    public static function dashboardWidgets(): array
    {
        $widgets = [];

        foreach (static::$modules as $module) {
            foreach ($module->dashboardWidgets() as $widget) {
                $widget['module'] = $module->name();
                $widgets[] = $widget;
            }
        }

        usort($widgets, fn($a, $b) => ($a['order'] ?? 99) <=> ($b['order'] ?? 99));

        return $widgets;
    }

    /**
     * Get all permissions from all modules.
     */
    public static function allPermissions(): array
    {
        $permissions = [];

        foreach (static::$modules as $module) {
            foreach ($module->permissions() as $permission) {
                $permissions[] = [
                    'module' => $module->name(),
                    'slug'   => $permission,
                    'name'   => static::formatPermissionName($permission),
                ];
            }
        }

        return $permissions;
    }

    /**
     * Format a permission slug into a human-readable name.
     */
    protected static function formatPermissionName(string $slug): string
    {
        return ucwords(str_replace(['.', '_', '-'], ' ', $slug));
    }

    /**
     * Check if a module is registered.
     */
    public static function has(string $name): bool
    {
        return isset(static::$modules[$name]);
    }

    /**
     * Reset the registry (useful for testing).
     */
    public static function reset(): void
    {
        static::$modules = [];
        static::$discovered = false;
    }
}
