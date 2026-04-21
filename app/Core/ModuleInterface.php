<?php

namespace App\Core;

interface ModuleInterface
{
    /**
     * Get the module name.
     */
    public function name(): string;

    /**
     * Get the module version.
     */
    public function version(): string;

    /**
     * Get the module description.
     */
    public function description(): string;

    /**
     * Get all RBAC permissions this module registers.
     */
    public function permissions(): array;

    /**
     * Get sidebar navigation items.
     * Each item: ['label' => '', 'icon' => '', 'route' => '', 'group' => '', 'order' => 0]
     */
    public function navigationItems(): array;

    /**
     * Get dashboard widgets this module contributes.
     * Each widget: ['slug' => '', 'type' => '', 'title' => '', 'component' => '', 'order' => 0]
     */
    public function dashboardWidgets(): array;

    /**
     * Get path to module migrations directory.
     */
    public function migrations(): string;

    /**
     * Get route file paths.
     * ['web' => 'path/to/web.php', 'api' => 'path/to/api.php']
     */
    public function routes(): array;

    /**
     * Boot the module — register observers, event listeners, policies, etc.
     */
    public function boot(): void;

    /**
     * Check if this module is currently enabled.
     */
    public function isEnabled(): bool;
}
