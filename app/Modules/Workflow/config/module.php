<?php

return [
    'name'        => 'Workflow',
    'slug'        => 'workflow',
    'version'     => '1.0.0',
    'description' => 'Ticket workflow engine and status transitions',
    'enabled'     => true,
    'icon'        => 'workflow',
    'nav_label'   => null,
    'nav_group'   => null,
    'nav_order'   => 99,
    'permissions' => ['workflow.transition', 'workflow.assign', 'workflow.history.view'],
    'depends_on'  => ['Auth', 'Tickets'],
];
