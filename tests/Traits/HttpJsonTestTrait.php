<?php

declare(strict_types=1);

namespace App\Test\Traits;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\UriInterface;

trait HttpJsonTestTrait
{
    protected function createJsonRequest(
        string $method,
        string|UriInterface $uri,
        ?array $data = null
    ): ServerRequestInterface {
        $request = $this->createRequest($method, $uri);

        if ($data !== null) {
            $request->getBody()->write((string) json_encode($data));
        }

        return $request->withHeader('Content-Type', 'application/json');
    }

    protected function assertJsonContentType(ResponseInterface $response): void
    {
        $this->assertStringContainsString('application/json', $response->getHeaderLine('Content-Type'));
    }

    protected function getJsonData(ResponseInterface $response): array
    {
        $actual = (string) $response->getBody();
        $this->assertJson($actual);

        return (array) json_decode($actual, true);
    }

    protected function assertJsonData(array $expected, ResponseInterface $response): void
    {
        $this->assertSame($expected, $this->getJsonData($response));
    }

    protected function assertJsonValue(mixed $expected, string $path, ResponseInterface $response): void
    {
        $data = $this->getJsonData($response);

        $this->assertSame($expected, $this->getArrayValue($data, $path));
    }
}
