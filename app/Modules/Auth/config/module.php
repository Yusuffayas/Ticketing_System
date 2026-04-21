<?php

return [
    'name'        => 'Auth',
    'slug'        => 'auth',
    'version'     => '1.0.0',
    'description' => 'Authentication, user management, roles, and permissions',
    'enabled'     => true,
    'icon'        => 'shield-check',
    'nav_label'   => 'User Management',
    'nav_route'   => '/admin/users',
    'nav_group'   => 'Administration',
    'nav_order'   => 90,
    'nav_children' => [
        ['label' => 'Users', 'route' => '/admin/users', 'icon' => 'users', 'permission' => 'auth.users.view'],
        ['label' => 'Roles', 'route' => '/admin/roles', 'icon' => 'key', 'permission' => 'auth.roles.view'],
        ['label' => 'Groups', 'route' => '/admin/groups', 'icon' => 'user-group', 'permission' => 'auth.groups.view'],
    ],
    'permissions' => [
        'auth.users.view',
        'auth.users.create',
        'auth.users.edit',
        'auth.users.delete',
        'auth.roles.view',
        'auth.roles.create',
        'auth.roles.edit',
        'auth.roles.delete',
        'auth.groups.view',
        'auth.groups.manage',
        'auth.permissions.view',
        'auth.permissions.manage',
    ],
    'depends_on' => [],
];
