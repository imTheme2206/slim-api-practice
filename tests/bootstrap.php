<?php

declare(strict_types=1);

use Phinx\Config\Config as PhinxConfig;
use Phinx\Migration\Manager as PhinxManager;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;

require __DIR__ . '/../vendor/autoload.php';

// Ensure the application runs in test mode
global $argv;
putenv('APP_ENV=test');
$_ENV['APP_ENV'] = 'test';

$phinxConfig = new PhinxConfig(require __DIR__ . '/../phinx.php');
$input = new ArrayInput([]);
$output = new NullOutput();

$manager = new PhinxManager($phinxConfig, $input, $output);
$manager->migrate('testing');
$manager->seed('testing');
