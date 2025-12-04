<?php

declare(strict_types=1);

$settings = require __DIR__ . '/defaults.php';

$appEnv = getenv('APP_ENV') ?: ($_ENV['APP_ENV'] ?? 'local');
$_ENV['APP_ENV'] = $appEnv;

$configFiles = [
    __DIR__ . sprintf('/local.%s.php', $appEnv),
    __DIR__ . '/env.php',
    __DIR__ . '/../env.php',
];

foreach ($configFiles as $configFile) {
    if (!is_file($configFile)) {
        continue;
    }

    $local = require $configFile;

    if (is_callable($local)) {
        $settings = $local($settings);
    }
}

return $settings;
