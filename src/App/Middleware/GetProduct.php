<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Repositories\ProductRepository;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Exception\HttpNotFoundException;
use Slim\Routing\RouteContext;

class GetProduct
{
    public function __construct(private ProductRepository $repo) {}

    public function __invoke(
        ServerRequestInterface $req,
        RequestHandlerInterface $handler,
    ): ResponseInterface {
        $ctx = RouteContext::fromRequest($req);
        $route = $ctx->getRoute();

        $id = $route->getArgument("id");
        $data = $this->repo->getById((int) $id);

        if ($data === false) {
            throw new HttpNotFoundException($req, message: "product not found");
        }

        $req = $req->withAttribute("product", $data);

        $resp = $handler->handle($req);

        return $resp->withHeader("Content-Type", "application/json");
    }
}
