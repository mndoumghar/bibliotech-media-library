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
        $stmt = $this->conn ->prepare(
                "SELECT * FROM books WHERE id = :id"
        );

        $stmt->execute([
            'id' => $id
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    public function create(array $data): int
    {
        $sql = "
            INSERT INTO books (
                isbn,
                title,
                author,
                publication_year,
                total_copies,
                available_copies
            )
            VALUES (
                :isbn,
                :title,
                :author,
                :publication_year,
                :total_copies,
                :available_copies
            )";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($data);
        $id = $this->conn->lastInsertId();
        return (int) $id;
    }

    public function update(int $id, array $data): int
    {
        $query = "
            UPDATE books
            SET
                isbn = :isbn,
                title = :title,
                author = :author,
                publication_year = :publication_year,
                total_copies = :total_copies,
                available_copies = :available_copies
            WHERE id = :id;
        ";

        $stmt = $this->conn-> prepare($query);
        $stmt->execute([
            'isbn' => $data['isbn'],
            'title' => $data['title'],
            'author' => $data['author'],
            'publication_year' => $data['publication_year'],
            'total_copies' => $data['total_copies'],
            'available_copies' => $data['available_copies'],
            'id' => $id
        ]);

        $rowCount = $stmt->rowCount();
        return $rowCount;
    }

    public function delete(int $id): int 
    {
        $query = "DELETE FROM books WHERE id = :id";

        $stm = $this->conn->prepare($query);

        $stm->execute([
            'id' =>$id
        ]);

        return $stmt->rowCount();
    }
}
