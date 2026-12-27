<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Book;
use InvalidArgumentException;
use OutOfBoundsException;
use PDO;
use Throwable;

final class BookRepository
{
    private const SELECT_BOOKS = "
    SELECT
        b.id,
        b.title,
        b.author,
        b.isbn,
        b.publication_year,
        b.number_of_copies,

        MIN(bc.category_id) AS category_id,

        COALESCE(
            GROUP_CONCAT(DISTINCT c.label SEPARATOR ', '),
            'Uncategorized'
        ) AS category,

        GROUP_CONCAT(DISTINCT bc.category_id) AS category_ids,

        COUNT(DISTINCT CASE
            WHEN l.actual_return_date IS NULL THEN l.id
        END) AS borrowed
        
        FROM books b
        LEFT JOIN book_categories bc ON bc.book_id = b.id
        LEFT JOIN categories c ON c.id = bc.category_id
        LEFT JOIN loans l ON l.book_id = b.id
    ";

    public function __construct(
        private PDO $pdo
    ) {}

    public function findAll(): array
    {
        $stmt = $this->pdo->prepare(
           self::SELECT_BOOKS . ' GROUP BY b.id ORDER BY b.id DESC'
        );
        $stmt->execute();

        return array_map(
            fn(array $row): Book => $this->mapToBook($row),
            $stmt->fetchAll()
        );
    }

    public function findById(int $id): ?Book
    {
        $stmt = $this->pdo->prepare(
            self::SELECT_BOOKS . ' WHERE b.id = :id GROUP BY b.id'
        );

        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->mapToBook($row) : null;
    }

    public function findAllCategories(): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, label, COALESCE(description, \'\') AS description
             FROM categories
             ORDER BY label ASC'
        );
        $stmt->execute();

        return array_map(
            static fn(array $row): array => [
                'id' => (int) $row['id'],
                'label' => $row['label'],
                'description' => $row['description']
            ],
            $stmt->fetchAll()
        );
    }

    public function categoryExists(int $categoryId): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT 1 FROM categories WHERE id = :id LIMIT 1'
        );

        $stmt->execute(['id' => $categoryId]);

        return (bool) $stmt->fetchColumn();
    }

    public function create(Book $book, array $categoryIds = []): int
    {
        $this->pdo->beginTransaction();

        try {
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

            $id = (int) $this->pdo->lastInsertId();

            $this->syncCategories($id, $categoryIds);
            $this->pdo->commit();

            return $id;
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $error;
        }
    }

    public function update(Book $book, array $categoryIds = []): int
    {
        $id = $book->getId();

        if ($id === null) {
            throw new InvalidArgumentException(
                'Cannot update a book without an ID.'
            );
        }

        $this->pdo->beginTransaction();

        try {
            $currentBook = $this->findById($id);

            if ($currentBook === null) {
                throw new OutOfBoundsException('Book not found.');
            }

            if ($book->getNumberOfCopies() < $currentBook->getBorrowedCount()) {
                throw new InvalidArgumentException(
                    'Total copies cannot be lower than the number of active loans.'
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

            $this->syncCategories($id, $categoryIds);
            $affectedRows = $stmt->rowCount();

            $this->pdo->commit();

            return $affectedRows;
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $error;
        }
    }

    public function hasLoans(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT 1 FROM loans WHERE book_id = :id LIMIT 1'
        );

        $stmt->execute(['id' => $id]);

        return (bool) $stmt->fetchColumn();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM books WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    private function syncCategories(int $bookId, array $categoryIds): void
    {
        $categoryIds = array_values(array_unique($categoryIds));

        foreach ($categoryIds as $categoryId) {
            if (!$this->categoryExists($categoryId)) {
                throw new InvalidArgumentException('One or more selected categories do not exist.');
            }
        }

        $delete = $this->pdo->prepare(
            'DELETE FROM book_categories WHERE book_id = :book_id'
        );
        $delete->execute(['book_id' => $bookId]);

        $insert = $this->pdo->prepare(
            'INSERT INTO book_categories (book_id, category_id)
             VALUES (:book_id, :category_id)'
        );

        foreach ($categoryIds as $categoryId) {
            $insert->execute([
                'book_id' => $bookId,
                'category_id' => $categoryId
            ]);
        }
    }

    private function mapToBook(array $row): Book
    {
        $categoryIds = $row['category_ids'] !== null
            ? array_map('intval', explode(',', $row['category_ids']))
            : [];

        return new Book(
            $row['title'],
            $row['author'],
            $row['isbn'],
            $row['publication_year'] !== null
                ? (int) $row['publication_year']
                : null,
            (int) $row['number_of_copies'],
            (int) $row['id'],
            $row['category_id'] !== null
                ? (int) $row['category_id']
                : null,
            $row['category'],
            (int) $row['borrowed'],
            $categoryIds
        );
    }
}
