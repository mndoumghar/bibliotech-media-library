<?php

declare(strict_types=1);

class Book
{
    private PDO $conn;
    public function __construct(PDO $conn) {
        $this->conn = $conn;
    }

    public function all(): array {
        $stmt  = $this->conn->query("SELECT * FROM books;");
        $rows = $stmt ->fetchAll(PDO::FETCH_ASSOC);
        return $rows;
    }

    public function find(int $id): ?array
    {
    $stmt = $this->conn -> prepare(
            "SELECT * FROM books WHERE id = :id"
    );

    $stmt->execute([
        'id' => $id
    ]);

    $row = $stmt ->fetch(PDO::FETCH_ASSOC);
    return $row === false ? null : $row;
    }

}