<?php

return
[
    'paths' => [
        'migrations' => '%%PHINX_CONFIG_DIR%%/Database/migrations',
        'seeds' => '%%PHINX_CONFIG_DIR%%/Database/seeds'
    ],
    'environments' => [
        'default_migration_table' => 'phinxlog',
        'testing' => [
            'adapter' => 'pgsql',
            'host' => getenv('TEST_DB_HOST') ?: '127.0.0.1',
            'name' => getenv('TEST_DB_NAME') ?: 'testdb',
            'user' => getenv('TEST_DB_USER') ?: 'theme',
            'pass' => getenv('TEST_DB_PASSWORD') ?: 'secret',
            'port' => getenv('TEST_DB_PORT') ?: '9999',
            'charset' => 'utf8',
        ]
    ],
    'default_environment' => 'testing',
    'version_order' => 'creation'
];

