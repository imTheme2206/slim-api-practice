<?php
declare(strict_types=1);
namespace App;

use PDO;

class Database
{
    public function __construct(
        private ?string $host = null,
        private ?string $port = null,
        private ?string $name = null,
        private ?string $user = null,
        private ?string $password = null,
        private ?PDO $connection = null,
    ) {}

    public static function fromPDO(PDO $pdo): self
    {
        return new self(connection: $pdo);
    }

    public function getConnection(): PDO
    {
        if ($this->connection instanceof PDO) {
            return $this->connection;
        }

        $dsn = "pgsql:host=$this->host;port=$this->port;dbname=$this->name;options='--client_encoding=UTF8'";
        $this->connection = new PDO($dsn, $this->user, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);

        return $this->connection;
    }
}
