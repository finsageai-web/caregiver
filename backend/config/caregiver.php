<?php

return [
    // Public website (Next.js) where certificates are verified by code / QR.
    'public_web_url' => env('PUBLIC_WEB_URL', 'http://localhost:3000'),

    'otp' => [
        'length' => 6,
        'ttl_minutes' => (int) env('OTP_TTL_MINUTES', 5),
        'max_attempts' => 5,
        // Minimum seconds between two codes sent to the same phone.
        'resend_after_seconds' => 60,
        // Fixed code for local development and automated tests only. Never set in production.
        'test_code' => env('OTP_TEST_CODE'),
    ],

    // Driver for outgoing SMS: "log" writes to the log; a Bangladeshi gateway driver comes next.
    'sms_driver' => env('SMS_DRIVER', 'log'),

    'documents' => [
        'disk' => env('DOCUMENTS_DISK', 'documents'),
        'max_kb' => 10240,
        'mimes' => ['jpg', 'jpeg', 'png', 'pdf', 'webp'],
        'link_minutes' => 5,
    ],

    'locales' => ['bn', 'en'],
];
