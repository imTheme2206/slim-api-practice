<?php

declare(strict_types=1);

namespace App\Test\Traits;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\UriInterface;
use Slim\Psr7\Factory\RequestFactory;
use Slim\Psr7\Factory\ServerRequestFactory;
use Slim\Psr7\Factory\ResponseFactory;

trait HttpTestTrait
{
    protected function createRequest(
        string $method,
        string|UriInterface $uri,
        array $serverParams = []
    ): ServerRequestInterface {
        $factory = new ServerRequestFactory();

        return $factory->createServerRequest($method, $uri, $serverParams);
    }

    protected function createFormRequest(
        string $method,
        string|UriInterface $uri,
        ?array $data = null
    ): ServerRequestInterface {
        $request = $this->createRequest($method, $uri);

        if ($data !== null) {
            $request = $request->withParsedBody($data);
        }

        return $request->withHeader('Content-Type', 'application/x-www-form-urlencoded');
    }

    protected function createResponse(int $code = 200, string $reasonPhrase = ''): ResponseInterface
    {
        $factory = new ResponseFactory();

        return $factory->createResponse($code, $reasonPhrase);
    }

    protected function request(ServerRequestInterface $request): ResponseInterface
    {
        return $this->app->handle($request);
    }

    protected function assertResponseContains(string $expected, ResponseInterface $response): void
    {
        $body = (string) $response->getBody();

        $this->assertStringContainsString($expected, $body);
    }
}
