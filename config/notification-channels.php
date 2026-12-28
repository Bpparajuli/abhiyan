<?php

return [
    'channels' => [
        'in_app' => [
            'label' => 'In-App Notification',
            'enabled' => true,
        ],
        'email' => [
            'label' => 'Email',
            'enabled' => (bool) env('NOTIFICATIONS_EMAIL_ENABLED', true),
        ],
        'whatsapp' => [
            'label' => 'WhatsApp Business',
            'enabled' => (bool) env('NOTIFICATIONS_WHATSAPP_ENABLED', false),
        ],
        'sms' => [
            'label' => 'SMS',
            'enabled' => (bool) env('NOTIFICATIONS_SMS_ENABLED', false),
        ],
    ],

    'task_reminder_hours_before' => (int) env('TASK_REMINDER_HOURS_BEFORE', 24),
];
