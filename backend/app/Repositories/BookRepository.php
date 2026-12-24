<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Book;
use PDO;

final class BookRepository
{
    public function __construct(
        private PDO $pdo
    ) {}

    public function findAll(): array
    {
        $sql = '
            SELECT id, title, author, isbn, publication_year, number_of_copies
            FROM books
            ORDER BY id DESC
        ';

        $stmt = $this->pdo->query($sql);

        return array_map(
            fn(array $row): Book => $this->mapToBook($row),
            $stmt->fetchAll()
        );
    }

    public function findById(int $id): ?Book
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title, author, isbn, publication_year, number_of_copies
             FROM books
             WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();

        return $row ? $this->mapToBook($row) : null;
    }

    private function mapToBook(array $row): Book
    {
        return new Book(
            $row['title'],
            $row['author'],
            $row['isbn'],
            $row['publication_year'] !== null
                ? (int) $row['publication_year']
                : null,
            (int) $row['number_of_copies'],
            (int) $row['id']
        );
    }
}
