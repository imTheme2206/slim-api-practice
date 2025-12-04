<?php

declare(strict_types=1);

namespace App\Test\Traits;

use App\ProductApp;
use Slim\App;

trait AppTestTrait
{
    use ArrayTestTrait;
    use ContainerTestTrait;
    use HttpTestTrait;
    use HttpJsonTestTrait;

    protected App $app;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpApp();
    }

    protected function setUpApp(): void
    {
        $productApp = new ProductApp();
        $this->app = $productApp->get();

        $container = $this->app->getContainer();
        if ($container === null) {
            throw new \RuntimeException('Application container could not be initialized');
        }

        $this->setUpContainer($container);
    }
}
