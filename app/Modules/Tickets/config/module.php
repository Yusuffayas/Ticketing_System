<?php

return [
    'name'        => 'Tickets',
    'slug'        => 'tickets',
    'version'     => '1.0.0',
    'description' => 'IT Service Desk ticketing system',
    'enabled'     => true,
    'icon'        => 'ticket',
    'nav_label'   => 'Tickets',
    'nav_route'   => '/tickets',
    'nav_group'   => 'Service Desk',
    'nav_order'   => 2,
    'permissions' => [
        'tickets.view', 'tickets.create', 'tickets.edit',
        'tickets.delete', 'tickets.assign', 'tickets.close',
    ],
    'depends_on' => ['Auth'],
    'dashboard_widgets' => [
        ['slug' => 'open-tickets', 'type' => 'stat', 'title' => 'Open Tickets', 'order' => 1],
        ['slug' => 'in-progress', 'type' => 'stat', 'title' => 'In Progress', 'order' => 2],
        ['slug' => 'resolved-today', 'type' => 'stat', 'title' => 'Resolved Today', 'order' => 3],
        ['slug' => 'tickets-by-status', 'type' => 'chart', 'title' => 'Tickets by Status', 'order' => 5],
        ['slug' => 'tickets-by-priority', 'type' => 'chart', 'title' => 'Tickets by Priority', 'order' => 6],
    ],
];
