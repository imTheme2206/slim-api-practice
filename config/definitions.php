<?php

use App\Database;
use Psr\Container\ContainerInterface;

return [
    'settings' => static fn(): array => require __DIR__ . '/settings.php',

    Database::class => static function (ContainerInterface $container): Database {
        $settings = $container->get('settings');
        $dbSettings = $settings['db'] ?? [];

        return new Database(
            host: $dbSettings['host'] ?? null,
            port: $dbSettings['port'] ?? null,
            name: $dbSettings['name'] ?? null,
            user: $dbSettings['user'] ?? null,
            password: $dbSettings['password'] ?? null,
        );
    },
];
