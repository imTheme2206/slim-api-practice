<?php
declare(strict_types=1);

namespace App;

use App\Controllers\ProductIndex;
use App\Controllers\Products;
use App\Middleware\AddJSONResponseHeader;
use App\Middleware\GetProduct;
use DI\ContainerBuilder;
use Slim\App;
use Slim\Factory\AppFactory;
use Slim\Handlers\Strategies\RequestResponseArgs;

class ProductApp
{
    private $app;

    public function __construct()
    {
        $definitionsPath = __DIR__ . "/../../config/definitions.php";
        $builder = new ContainerBuilder();
        $container = $builder
            ->addDefinitions($definitionsPath)
            ->build();
        AppFactory::setContainer($container);
        $app = AppFactory::create();
        $collector = $app->getRouteCollector();
        $collector->setDefaultInvocationStrategy(new RequestResponseArgs());
        $app->addBodyParsingMiddleware();

        $errorMiddleware = $app->addErrorMiddleware(true, true, true);

        $errorHandler = $errorMiddleware->getDefaultErrorHandler();
        $errorHandler->forceContentType("application/json");

        $app->add(new AddJSONResponseHeader());

        $app->get("/api/products", ProductIndex::class);

        $app->get("/api/products/{id:[0-9]+}", [Products::class, "show"])->add(
            GetProduct::class,
        );

        $app->post("/api/products", [Products::class, "create"]);

        $app->patch("/api/products/{id:[0-9]+}", [
            Products::class,
            "update",
        ])->add(GetProduct::class);

        $app->delete("/api/products/{id:[0-9]+}", [
            Products::class,
            "delete",
        ])->add(GetProduct::class);

        $this->app = $app;
    }

    public function get(): App
    {
        return $this->app;
    }
}
