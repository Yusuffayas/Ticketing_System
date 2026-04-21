<?php

return [
    'name'        => 'Dashboard',
    'slug'        => 'dashboard',
    'version'     => '1.0.0',
    'description' => 'Main dashboard with widget registry and analytics',
    'enabled'     => true,
    'icon'        => 'dashboard',
    'nav_label'   => 'Dashboard',
    'nav_route'   => '/dashboard',
    'nav_group'   => 'Service Desk',
    'nav_order'   => 1,
    'permissions' => ['dashboard.view', 'dashboard.widgets.manage'],
    'depends_on'  => ['Auth'],
];
