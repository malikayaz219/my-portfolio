<?php

return [
    'name' => 'AI Brain Technologies',
    'tagline' => 'Smarter Solutions. Brighter Future.',

    // Owner account allowed into /admin (Filament).
    'admin_email' => env('ADMIN_EMAIL'),
    'admin_name' => env('ADMIN_NAME', 'Muhammad Ayaz'),
    'admin_password' => env('ADMIN_PASSWORD'),

    // Defaults used until the values are edited in Admin > Settings.
    'contact' => [
        'email' => 'aibraintechnologies@gmail.com',
        'phone' => '+92 306 1975787',
        'whatsapp' => 'https://wa.me/923061975787',
        'github' => 'https://github.com/malikayaz219',
        'linkedin' => 'https://linkedin.com/in/mayaz0764',
    ],

    // Where contact form notifications are sent.
    'notify_email' => env('CONTACT_NOTIFY_EMAIL', 'aibraintechnologies@gmail.com'),
];
