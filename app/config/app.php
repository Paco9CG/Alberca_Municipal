<?php

require_once __DIR__ . '/env.php';

return [

    'name' => getenv('APP_NAME') ?: 'ALBERCA MUNICIPAL',

    'environment' => getenv('APP_ENV') ?: 'production',

    'debug' => filter_var(
        getenv('APP_DEBUG') ?: false,
        FILTER_VALIDATE_BOOLEAN
    ),

    'url' => getenv('APP_URL') ?: 'http://localhost/ALBERCA_MUNICIPAL/public',

    'timezone' => getenv('APP_TIMEZONE') ?: 'America/Monterrey',
];