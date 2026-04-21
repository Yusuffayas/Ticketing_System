<?php

return [
    'name'        => 'SLA',
    'slug'        => 'sla',
    'version'     => '1.0.0',
    'description' => 'SLA policy management and breach tracking',
    'enabled'     => true,
    'icon'        => 'clock',
    'nav_label'   => null,
    'nav_group'   => null,
    'nav_order'   => 99,
    'permissions' => ['sla.view', 'sla.manage', 'sla.policies.edit'],
    'depends_on'  => ['Auth', 'Tickets'],
    'dashboard_widgets' => [
        ['slug' => 'sla-breached', 'type' => 'stat', 'title' => 'SLA Breached', 'order' => 4],
    ],
];
