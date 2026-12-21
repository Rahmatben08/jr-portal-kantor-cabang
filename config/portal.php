<?php

return [
    'trusted_proxies' => env('TRUSTED_PROXIES', ''),

    'consultation' => [
        // Batas pengajuan konsultasi per IP per jendela waktu
        'submit_rate_limit_max_attempts' => (int) env('CONSULTATION_RATE_LIMIT_MAX_ATTEMPTS', 5),
        'submit_rate_limit_decay_seconds' => (int) env('CONSULTATION_RATE_LIMIT_DECAY_SECONDS', 3600),

        // Batas percobaan PIN gagal pada pelacakan tiket
        'pin_max_attempts_per_ip' => (int) env('CONSULTATION_PIN_MAX_ATTEMPTS_PER_IP', 5),
        'pin_max_attempts_per_ticket' => (int) env('CONSULTATION_PIN_MAX_ATTEMPTS_PER_TICKET', 15),
        'pin_lockout_seconds' => (int) env('CONSULTATION_PIN_LOCKOUT_SECONDS', 900),
    ],

    'demo' => [
        'allow_seed' => filter_var(env('ALLOW_DEMO_SEED', false), FILTER_VALIDATE_BOOLEAN),
        'password' => env('DEMO_PASSWORD'),
        'totp_secret' => env('DEMO_TOTP_SECRET'),
    ],
];
