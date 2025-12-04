<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\ProductRepository;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;

class ProductIndex
{
    public function __construct(private ProductRepository $repos) {}

    public function __invoke(
        ServerRequestInterface $req,
        ResponseInterface $resp,
    ): ResponseInterface {
        $repo = $this->repos;

        $data = $repo->getAll();

        $body = json_encode($data);

        $resp->getBody()->write($body);

        return $resp;
    }
}
