<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\ProductRepository;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Valitron\Validator;

class Products
{
    public function __construct(
        private ProductRepository $repos,
        private Validator $validator,
    ) {
        $this->validator->mapFieldsRules([
            "name" => ["required"],
            "size" => ["required", "integer", ["min", 1]],
        ]);
    }

    public function show(
        ServerRequestInterface $req,
        ResponseInterface $resp,
        string $id,
    ): ResponseInterface {
        $data = $req->getAttribute("product");
        $body = json_encode($data);
        $resp->getBody()->write($body);

        return $resp;
    }

    public function create(
        ServerRequestInterface $req,
        ResponseInterface $resp,
    ): ResponseInterface {
        $body = $req->getParsedBody();

        $this->validator = $this->validator->withData($body);

        if (!$this->validator->validate()) {
            $resp->getBody()->write(json_encode($this->validator->errors()));
            return $resp->withStatus(422);
        }

        $id = $this->repos->create($body);

        $body = json_encode(["message" => "Product Created", "id" => $id]);

        $resp->getBody()->write($body);
        return $resp;
    }

    public function update(
        ServerRequestInterface $req,
        ResponseInterface $resp,
        string $id,
    ): ResponseInterface {
        $body = $req->getParsedBody();

        $this->validator = $this->validator->withData($body);

        if (!$this->validator->validate()) {
            $resp->getBody()->write(json_encode($this->validator->errors()));
            return $resp->withStatus(422);
        }
        $isUpdated = $this->repos->update((int) $id, $body);

        $body = json_encode([
            "message" => $isUpdated
                ? "Product updated."
                : "Product updated failed.",
        ]);

        $resp->getBody()->write($body);
        return $resp;
    }

    public function delete(
        ServerRequestInterface $req,
        ResponseInterface $resp,
        string $id,
    ): ResponseInterface {
        $body = $req->getParsedBody();

        $isUpdated = $this->repos->delete((int) $id);

        $body = json_encode([
            "message" => $isUpdated
                ? "Product deleted."
                : "Product deleted failed.",
        ]);

        $resp->getBody()->write($body);
        return $resp;
    }
}
