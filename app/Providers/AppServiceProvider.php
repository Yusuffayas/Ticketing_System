<?php

namespace App\Providers;

use App\Core\ModuleRegistry;
use App\Core\PermissionManager;
use App\Core\SidebarBuilder;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register PermissionManager as singleton
        $this->app->singleton(PermissionManager::class, function () {
            return new PermissionManager();
        });

        // Register SidebarBuilder as singleton
        $this->app->singleton(SidebarBuilder::class, function ($app) {
            return new SidebarBuilder($app->make(PermissionManager::class));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Discover and register all modules
        ModuleRegistry::discover();

        // Register the dynamic Gate check using PermissionManager
        Gate::before(function ($user, $ability) {
            $permissionManager = app(PermissionManager::class);

            // Ultra Super Admin bypasses all gates
            if ($permissionManager->roleLevel($user) >= 100) {
                return true;
            }

            return null;
        });

        // Share sidebar data with all views
        view()->composer('layouts.app', function ($view) {
            $sidebarBuilder = app(SidebarBuilder::class);
            $view->with('sidebarNavigation', $sidebarBuilder->build());
        });
    }
}
