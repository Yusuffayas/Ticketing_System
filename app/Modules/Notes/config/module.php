<?php

return [
    'name'        => 'Notes',
    'slug'        => 'notes',
    'version'     => '1.0.0',
    'description' => 'Ticket notes with customer/internal visibility',
    'enabled'     => true,
    'icon'        => 'notes',
    'nav_label'   => null,
    'nav_group'   => null,
    'nav_order'   => 99,
    'permissions' => ['notes.view', 'notes.create', 'notes.edit', 'notes.delete', 'notes.internal.view'],
    'depends_on'  => ['Auth', 'Tickets'],
];
