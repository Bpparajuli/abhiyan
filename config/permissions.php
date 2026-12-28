<?php

return [
    'modules' => [
        'packages' => ['view', 'create', 'edit', 'delete'],
        'destinations' => ['view', 'create', 'edit', 'delete'],
        'hotels' => ['view', 'create', 'edit', 'delete'],
        'transports' => ['view', 'create', 'edit', 'delete'],
        'rentals' => ['view', 'create', 'edit', 'delete'],
        'guides' => ['view', 'create', 'edit', 'delete'],
        'bookings' => ['view', 'edit', 'update_status', 'record_payment'],
        'customers' => ['view', 'create', 'edit', 'delete'],
        'leads' => ['view', 'create', 'edit', 'delete', 'convert'],
        'quotes' => ['view', 'create', 'edit', 'delete', 'send', 'convert'],
        'tasks' => ['view', 'create', 'edit', 'delete', 'assign'],
        'blog' => ['view', 'create', 'edit', 'delete'],
        'pages' => ['view', 'create', 'edit', 'delete'],
        'media' => ['view', 'upload', 'delete'],
        'finance' => ['view', 'create', 'edit', 'delete', 'mark_paid'],
        'reports' => ['view', 'export'],
        'users' => ['view', 'create', 'edit', 'delete', 'configure'],
    ],

    'role_permissions' => [
        'super_admin' => ['*'],
        'admin' => ['*'],
        'editor' => [
            'packages.view', 'packages.create', 'packages.edit',
            'destinations.view', 'destinations.create', 'destinations.edit',
            'hotels.view', 'hotels.create', 'hotels.edit',
            'blog.view', 'blog.create', 'blog.edit',
            'pages.view', 'pages.create', 'pages.edit',
            'media.view', 'media.upload',
            'tasks.view',
        ],
        'staff' => [
            'bookings.view', 'bookings.update_status',
            'customers.view', 'customers.create', 'customers.edit',
            'leads.view', 'leads.create', 'leads.edit',
            'quotes.view', 'quotes.create', 'quotes.edit', 'quotes.send',
            'tasks.view',
        ],
    ],
];
