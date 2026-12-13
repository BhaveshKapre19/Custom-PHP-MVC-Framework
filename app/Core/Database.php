<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use PDOStatement;

class Database
{
    private PDO $dbh;
    private ?PDOStatement $stmt = null;

    public function __construct(?PDO $pdo = null)
    {
        if ($pdo !== null) {
            $this->dbh = $pdo;
            return;
        }

        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->dbh = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log('Database connection failed: ' . $e->getMessage());
            http_response_code(500);
            exit('Database connection failed.');
        }
    }

    public function query(string $sql): void
    {
        $this->stmt = $this->dbh->prepare($sql);
    }

    public function bind(string $param, mixed $value, ?int $type = null): void
    {
        if ($type === null) {
            $type = match (true) {
                is_int($value) => PDO::PARAM_INT,
                is_bool($value) => PDO::PARAM_BOOL,
                $value === null => PDO::PARAM_NULL,
                default => PDO::PARAM_STR,
            };
        }

        $this->stmt?->bindValue($param, $value, $type);
    }

    public function execute(): bool
    {
        return $this->stmt !== null && $this->stmt->execute();
    }

    /**
     * @return list<object>
     */
    public function resultSet(): array
    {
        $this->execute();
        return $this->stmt?->fetchAll(PDO::FETCH_OBJ) ?: [];
    }

    public function single(): object|false
    {
        $this->execute();
        return $this->stmt?->fetch(PDO::FETCH_OBJ) ?? false;
    }

    public function rowCount(): int
    {
        return $this->stmt?->rowCount() ?? 0;
    }

    public function lastInsertId(): string|false
    {
        return $this->dbh->lastInsertId();
    }
}
