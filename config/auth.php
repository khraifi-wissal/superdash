<?php

declare(strict_types=1);

return [
    'password_algo'         => PASSWORD_ARGON2ID,
    'password_options'      => ['memory_cost' => 65536, 'time_cost' => 4, 'threads' => 3],
    'refresh_token_ttl'     => (int)($_ENV['REFRESH_TOKEN_TTL_DAYS'] ?? 30),  // days
    'login_max_attempts'    => (int)($_ENV['LOGIN_MAX_ATTEMPTS'] ?? 5),
    'login_lockout_minutes' => (int)($_ENV['LOGIN_LOCKOUT_MINUTES'] ?? 15),
    'csrf_token_length'     => 32,
    'email_verify_ttl'      => 24,   // hours
    'password_reset_ttl'    => 1,    // hour
];
