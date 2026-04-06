<?php

declare(strict_types=1);

return [
    'name'    => $_ENV['APP_NAME']  ?? 'SuperDash',
    'env'     => $_ENV['APP_ENV']   ?? 'production',
    'debug'   => ($_ENV['APP_DEBUG'] ?? 'false') === 'true',
    'url'     => $_ENV['APP_URL']   ?? 'http://localhost',
    'secret'  => $_ENV['APP_SECRET'] ?? '',
    'locale'  => 'fr',
    'timezone'=> 'Africa/Tunis',
];
