<?php

declare(strict_types=1);

return [
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '9999',
        'name' => getenv('DB_NAME') ?: 'default',
        'user' => getenv('DB_USER') ?: 'theme',
        'password' => getenv('DB_PASSWORD') ?: 'secret',
    ],
];
