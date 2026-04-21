<?php

namespace App\Modules\Auth;

use App\Core\BaseModule;

class AuthModule extends BaseModule
{
    public function boot(): void
    {
        // Register auth-specific observers, listeners, etc.
    }

    public function dashboardWidgets(): array
    {
        return [
            [
                'slug'      => 'total-users',
                'type'      => 'stat',
                'title'     => 'Total Users',
                'component' => 'dashboard::widgets.total-users',
                'order'     => 50,
            ],
        ];
    }
}
