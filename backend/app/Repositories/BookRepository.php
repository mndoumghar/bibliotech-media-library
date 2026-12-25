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

    
    public function create(Book $book): int
{

      $sql = '
            INSERT INTO books (
                  title,
                  author,
                  isbn,
                  publication_year,
                  number_of_copies
            )
            VALUES (
                  :title,
                  :author,
                  :isbn,
                  :publication_year,
                  :number_of_copies
            )
      ';

      $stmt = $this->pdo->prepare($sql);

      $stmt->execute([
            'title' => $book->getTitle(),
            'author' => $book->getAuthor(),
            'isbn' => $book->getIsbn(),
            'publication_year' => $book->getPublicationYear(),
            'number_of_copies' => $book->getNumberOfCopies()
      ]);

      return (int) $this->pdo->lastInsertId();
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


            public function update(Book $book): int
{
    $id = $book->getId();

    if ($id === null) {
        throw new \InvalidArgumentException(
            'Cannot update a book without an ID.'
        );
    }

    $sql = '
        UPDATE books
        SET
            title = :title,
            author = :author,
            isbn = :isbn,
            publication_year = :publication_year,
            number_of_copies = :number_of_copies
        WHERE id = :id
    ';

    $stmt = $this->pdo->prepare($sql);

      $stmt->execute([
            'title' => $book->getTitle(),
            'author' => $book->getAuthor(),
            'isbn' => $book->getIsbn(),
            'publication_year' => $book->getPublicationYear(),
            'number_of_copies' => $book->getNumberOfCopies(),
            'id' => $id
      ]);

      return $stmt->rowCount();

      }
      
      public function delete(int $id): int
      {
      $sql = 'DELETE FROM books WHERE id = :id';

      $stmt = $this->pdo->prepare($sql);

      $stmt->execute([
            'id' => $id
      ]);

      return $stmt->rowCount();
      }
}
