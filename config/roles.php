<?php

return [
    'super_admin' => [
        'label' => 'Super Administrator',
        'description' => 'Unrestricted access to all system modules, user creation, and configuration.',
        'is_admin' => true,
    ],
    'admin' => [
        'label' => 'Administrator',
        'description' => 'Full operational access to travel catalog, CRM, bookings, CMS, finance, and reports.',
        'is_admin' => true,
    ],
    'editor' => [
        'label' => 'Content Editor',
        'description' => 'Manages CMS content, pages, blog, media, and assigned travel catalog items.',
        'is_admin' => false,
    ],
    'staff' => [
        'label' => 'Staff / Travel Agent',
        'description' => 'Handles assigned CRM leads, quotes, bookings, tasks, and calendar events.',
        'is_admin' => false,
    ],
    'customer' => [
        'label' => 'Customer / Traveler',
        'description' => 'Self-service portal access to view personal bookings, quotes, invoices, and profile.',
        'is_admin' => false,
    ],
];
