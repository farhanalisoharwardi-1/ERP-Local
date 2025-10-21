<?php

return [
    // Superadmin can configure per-tenant security options. These defaults apply if not overridden.
    'defaults' => [
        'login_identity' => 'cnic_email', // cnic|email|both
        'password_required' => true,
        'otp_enabled' => false,
        'two_factor_enabled' => false,
        'captcha_enabled' => false,
        'otp_delivery' => 'email', // email|sms
    ],

    // OTP settings
    'otp' => [
        'digits' => 6,
        'ttl_seconds' => 300,
    ],
];
