<?php

namespace App\Core;

use Illuminate\Support\Facades\File;

abstract class BaseModule implements ModuleInterface
{
    protected array $config = [];
    protected string $basePath;

    public function __construct()
    {
        $this->basePath = $this->getBasePath();
        $this->loadConfig();
    }

    /**
     * Get the base path of this module.
     */
    protected function getBasePath(): string
    {
        $reflection = new \ReflectionClass(static::class);
        return dirname($reflection->getFileName());
    }

    /**
     * Load the module config/module.php manifest.
     */
    protected function loadConfig(): void
    {
        $configPath = $this->basePath . '/config/module.php';
        if (File::exists($configPath)) {
            $this->config = require $configPath;
        }
    }

    /**
     * Get a config value from the module manifest.
     */
    protected function config(string $key, mixed $default = null): mixed
    {
        return data_get($this->config, $key, $default);
    }

    public function name(): string
    {
        return $this->config('name', class_basename(static::class));
    }

    public function version(): string
    {
        return $this->config('version', '1.0.0');
    }

    public function description(): string
    {
        return $this->config('description', '');
    }

    public function permissions(): array
    {
        return $this->config('permissions', []);
    }

    public function navigationItems(): array
    {
        $items = [];
        $navLabel = $this->config('nav_label');
        
        if ($navLabel) {
            $items[] = [
                'label'  => $navLabel,
                'icon'   => $this->config('icon', 'circle'),
                'route'  => $this->config('nav_route', '#'),
                'group'  => $this->config('nav_group', 'General'),
                'order'  => $this->config('nav_order', 99),
                'slug'   => $this->config('slug', strtolower($this->name())),
                'children' => $this->config('nav_children', []),
            ];
        }

        return $items;
    }

    public function dashboardWidgets(): array
    {
        return $this->config('dashboard_widgets', []);
    }

    public function migrations(): string
    {
        return $this->basePath . '/database/migrations';
    }

    public function routes(): array
    {
        $routes = [];
        $webRoute = $this->basePath . '/routes/web.php';
        $apiRoute = $this->basePath . '/routes/api.php';

        if (File::exists($webRoute)) {
            $routes['web'] = $webRoute;
        }
        if (File::exists($apiRoute)) {
            $routes['api'] = $apiRoute;
        }

        return $routes;
    }

    public function isEnabled(): bool
    {
        return $this->config('enabled', true);
    }

    /**
     * Get the module's slug identifier.
     */
    public function slug(): string
    {
        return $this->config('slug', strtolower($this->name()));
    }

    /**
     * Get the module's view namespace.
     */
    public function viewNamespace(): string
    {
        return strtolower($this->name());
    }

    /**
     * Get path to the module's views directory.
     */
    public function viewsPath(): string
    {
        return $this->basePath . '/resources/views';
    }

    /**
     * Get module dependencies.
     */
    public function dependsOn(): array
    {
        return $this->config('depends_on', []);
    }
}
