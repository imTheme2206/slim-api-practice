<?php

declare(strict_types=1);

namespace App\Middleware;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class AddJSONResponseHeader
{
    public function __invoke(
        ServerRequestInterface $req,
        RequestHandlerInterface $handler,
    ): ResponseInterface {
        $resp = $handler->handle($req);

        return $resp->withHeader("Content-Type", "application/json");
    }
}
