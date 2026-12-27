<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class LibraryRepository
{
    public function __construct(
        private PDO $pdo
    ) {}

    public function findAll(): array
    {
        return [
            'books' => $this->findBooks(),
            'members' => $this->findMembers(),
            'categories' => $this->findCategories(),
            'loans' => $this->findLoans()
        ];
    }

    private function findBooks(): array
    {
        $sql = '
            SELECT
                b.id,
                b.title,
                b.author,
                b.isbn,
                b.publication_year AS year,
                COALESCE(
                    (
                        SELECT c2.label
                        FROM book_categories bc2
                        INNER JOIN categories c2 ON c2.id = bc2.category_id
                        WHERE bc2.book_id = b.id
                        ORDER BY c2.label, c2.id
                        LIMIT 1
                    ),
                    "Uncategorized"
                ) AS category,
                (
                    SELECT bc2.category_id
                    FROM book_categories bc2
                    INNER JOIN categories c2 ON c2.id = bc2.category_id
                    WHERE bc2.book_id = b.id
                    ORDER BY c2.label, c2.id
                    LIMIT 1
                ) AS categoryId,
                (
                    SELECT GROUP_CONCAT(bc2.category_id ORDER BY bc2.category_id)
                    FROM book_categories bc2
                    WHERE bc2.book_id = b.id
                ) AS categoryIds,
                b.number_of_copies AS copies,
                COUNT(DISTINCT CASE
                    WHEN l.actual_return_date IS NULL THEN l.id
                END) AS borrowed,
                GREATEST(
                    b.number_of_copies - COUNT(DISTINCT CASE
                        WHEN l.actual_return_date IS NULL THEN l.id
                    END),
                    0
                ) AS available
            FROM books b
            LEFT JOIN loans l ON l.book_id = b.id
            GROUP BY b.id
            ORDER BY b.id DESC
        ';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(static fn(array $row): array => [
            'id' => (int) $row['id'],
            'title' => $row['title'],
            'author' => $row['author'],
            'isbn' => $row['isbn'],
            'categoryId' => $row['categoryId'] !== null
                ? (int) $row['categoryId']
                : null,
            'year' => $row['year'] !== null ? (int) $row['year'] : null,
            'category' => $row['category'],
            'categoryIds' => $row['categoryIds'] !== null
                ? array_map('intval', explode(',', $row['categoryIds']))
                : [],
            'copies' => (int) $row['copies'],
            'borrowed' => (int) $row['borrowed'],
            'available' => (int) $row['available']
        ], $rows);
    }

    private function findMembers(): array
    {
        $sql = "
            SELECT
                id,
                first_name AS first,
                last_name AS last,
                email,
                phone,
                DATE_FORMAT(registration_date, '%b %d, %Y') AS registered,
                CASE
                    WHEN status = 'active' THEN 'Active'
                    ELSE 'Suspended'
                END AS status
            FROM members
            ORDER BY id DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(static fn(array $row): array => [
            ...$row,
            'id' => (int) $row['id']
        ], $rows);
    }

    private function findCategories(): array
    {
        $sql = '
            SELECT
                c.id,
                c.label,
                c.description,
                COUNT(DISTINCT bc.book_id) AS bookCount
            FROM categories c
            LEFT JOIN book_categories bc ON bc.category_id = c.id
            GROUP BY c.id
            ORDER BY c.label
        ';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $colors = ['purple', 'blue', 'green', 'orange'];

        return array_map(static function (array $row) use ($colors): array {
            $id = (int) $row['id'];
            
            return [
                'id' => $id,
                'label' => $row['label'],
                'description' => $row['description'],
                'bookCount' => (int) $row['bookCount'],
                'color' => $colors[($id - 1) % count($colors)]
            ];
        }, $rows);
    }

    private function findLoans(): array
    {
        $sql = "
            SELECT
                id,
                member_id AS memberId,
                book_id AS bookId,
                DATE_FORMAT(loan_date, '%b %d, %Y') AS loanDate,
                DATE_FORMAT(expected_return_date, '%b %d, %Y') AS dueDate,
                COALESCE(
                    DATE_FORMAT(actual_return_date, '%b %d, %Y'),
                    '—'
                ) AS returned,
                CASE
                    WHEN actual_return_date IS NOT NULL THEN 'Returned'
                    WHEN expected_return_date < CURRENT_DATE() THEN 'Overdue'
                    ELSE 'Active'
                END AS status
            FROM loans
            ORDER BY loan_date DESC, id DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(static fn(array $row): array => [
            ...$row,
            'id' => (int) $row['id'],
            'memberId' => (int) $row['memberId'],
            'bookId' => (int) $row['bookId']
        ], $rows);
    }
}