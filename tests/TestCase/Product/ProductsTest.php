<?php

declare(strict_types=1);

namespace App\Test\TestCase\Product;

use App\Test\Traits\AppTestTrait;
use Fig\Http\Message\StatusCodeInterface;
use PHPUnit\Framework\TestCase;

final class ProductsTest extends TestCase
{
    use AppTestTrait;

    public function testProductShow(): void
    {
        $request = $this->createRequest('GET', '/api/products/1');
        $response = $this->request($request);

        $this->assertSame(StatusCodeInterface::STATUS_OK, $response->getStatusCode());
    }

    public function testProductIndex(): void
    {
        $request = $this->createRequest('GET', '/api/products');
        $response = $this->request($request);

        $this->assertSame(StatusCodeInterface::STATUS_OK, $response->getStatusCode());
    }

    public function testProductCreate(): void
    {
        $request = $this->createJsonRequest('POST', '/api/products', [
            'name' => 'Product One',
            'description' => 'Product One Description',
            'size' => 10,
        ]);

        $response = $this->request($request);

        $this->assertSame(StatusCodeInterface::STATUS_OK, $response->getStatusCode());
    }
}
