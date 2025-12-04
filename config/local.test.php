<?php

declare(strict_types=1);

return static function (array $settings): array {
    $settings['db'] = array_merge(
        $settings['db'] ?? [],
        [
            'host' => getenv('TEST_DB_HOST') ?: '127.0.0.1',
            'port' => getenv('TEST_DB_PORT') ?: '9999',
            'name' => getenv('TEST_DB_NAME') ?: 'testdb',
            'user' => getenv('TEST_DB_USER') ?: 'theme',
            'password' => getenv('TEST_DB_PASSWORD') ?: 'secret',
        ],
    );

    return $settings;
};
