<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database;
use Error;
use PDO;

class ProductRepository
{
    public function __construct(private Database $db) {}

    public function getAll(): array
    {
        $pdo = $this->db->getConnection();

        return $pdo->query("select * from product")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|bool
    {
        $query = "select * from product where id = :id";

        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare($query);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data): string|bool
    {
        $query =
            "insert into product (name, description, size) values (:name, :description, :size)";

        $pdo = $this->db->getConnection();

        $stmt = $pdo->prepare($query);

        $stmt->bindValue(":name", $data["name"], PDO::PARAM_STR);
        $stmt->bindValue(
            ":description",
            empty($data["description"]) ? null : $data["description"],
            PDO::PARAM_STR,
        );
        $stmt->bindValue(":size", $data["size"], PDO::PARAM_INT);

        $stmt->execute();

        return $pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        try {
            $query =
                "update product set name = :name, description = :description, size = :size where id = :id";

            $pdo = $this->db->getConnection();

            $stmt = $pdo->prepare($query);

            $stmt->bindValue(":name", $data["name"], PDO::PARAM_STR);

            $isDescriptionEmpty = empty($data["description"]);

            $stmt->bindValue(
                ":description",
                $isDescriptionEmpty ? null : $data["description"],
                $isDescriptionEmpty ? PDO::PARAM_NULL : PDO::PARAM_STR,
            );
            $stmt->bindValue(":size", $data["size"], PDO::PARAM_INT);
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);

            $stmt->execute();
            return true;
        } catch (Error $e) {
            return false;
        }
    }
    public function delete(int $id): bool
    {
        try {
            $query = "delete from product where id = :id";

            $pdo = $this->db->getConnection();

            $stmt = $pdo->prepare($query);

            $stmt->bindValue(":id", $id);

            $stmt->execute();
            return true;
        } catch (Error $e) {
            return false;
        }
    }
}
