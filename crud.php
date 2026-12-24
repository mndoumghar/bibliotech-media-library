<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

/*
 * Temporary compatibility functions.
 * The old dashboard still uses these until index.php is migrated.
 */
function getAllAuthor(PDO $pdo): array
{
    $stmt = $pdo->prepare('SELECT * FROM authors ORDER BY name');
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function insertAuthor(PDO $pdo, string $author): int
{
    $stmt = $pdo->prepare('INSERT INTO authors (name) VALUES (:name)');
    $stmt->execute(['name' => $author]);
    return (int) $pdo->lastInsertId();
}

function updateAuthor(PDO $pdo, int $id, string $name): int
{
    $stmt = $pdo->prepare('UPDATE authors SET name = :name WHERE id = :id');
    $stmt->execute(['name' => $name, 'id' => $id]);
    return $stmt->rowCount();
}

function deleteAuthor(PDO $pdo, int $id): int
{
    $stmt = $pdo->prepare('DELETE FROM authors WHERE id = :id');
    $stmt->execute(['id' => $id]);
    return $stmt->rowCount();
}


/*
 * Legacy book functions kept for the existing index.php until its migration.
 */
function getBooksList(PDO $pdo): array
{
    $stmt = $pdo->prepare(
        'SELECT b.id, b.isbn, b.title, b.author_id,
                a.name AS author_name, b.publication_year,
                b.total_copies, b.available_copies
         FROM books b
         INNER JOIN authors a ON a.id = b.author_id
         ORDER BY b.id DESC'
    );
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function insertBook(
    PDO $pdo,
    string $isbn,
    string $title,
    int $authorId,
    ?int $year,
    int $totalCopies,
    int $availableCopies
): int {
    $stmt = $pdo->prepare(
        'INSERT INTO books
            (isbn, title, author_id, publication_year, total_copies, available_copies)
         VALUES
            (:isbn, :title, :author_id, :year, :total_copies, :available_copies)'
    );
    $stmt->execute([
        'isbn' => $isbn,
        'title' => $title,
        'author_id' => $authorId,
        'year' => $year,
        'total_copies' => $totalCopies,
        'available_copies' => $availableCopies
    ]);

    return (int) $pdo->lastInsertId();
}

/*
 * Shared helper for the books/categories many-to-many relationship.
 */
function normalizeCategoryIds(array $categoryIds): array
{
    $ids = array_map('intval', $categoryIds);
    $ids = array_filter($ids, static fn (int $id): bool => $id > 0);
    return array_values(array_unique($ids));
}

function syncBookCategories(PDO $pdo, int $bookId, array $categoryIds): void
{
    $delete = $pdo->prepare(
        'DELETE FROM book_categories WHERE book_id = :book_id'
    );
    $delete->execute(['book_id' => $bookId]);

    $insert = $pdo->prepare(
        'INSERT INTO book_categories (book_id, category_id)
         VALUES (:book_id, :category_id)'
    );

    foreach (normalizeCategoryIds($categoryIds) as $categoryId) {
        $insert->execute([
            'book_id' => $bookId,
            'category_id' => $categoryId
        ]);
    }
}

/*
 * Books
 */
function getLibraryBooks(PDO $pdo, string $search = ''): array
{
    $sql = "
        SELECT
            b.id,
            b.title,
            b.author,
            b.isbn,
            b.publication_year,
            b.number_of_copies,
            (
                SELECT COUNT(*)
                FROM loans l
                WHERE l.book_id = b.id
                  AND l.actual_return_date IS NULL
            ) AS borrowed_copies,
            GREATEST(
                b.number_of_copies - (
                    SELECT COUNT(*)
                    FROM loans l
                    WHERE l.book_id = b.id
                      AND l.actual_return_date IS NULL
                ),
                0
            ) AS available_copies,
            (
                SELECT GROUP_CONCAT(c.label ORDER BY c.label SEPARATOR ', ')
                FROM book_categories bc
                INNER JOIN categories c ON c.id = bc.category_id
                WHERE bc.book_id = b.id
            ) AS category_names
        FROM books b
    ";

    if ($search !== '') {
        $sql .= ' WHERE b.title LIKE :title_search OR b.author LIKE :author_search';
    }

    $sql .= ' ORDER BY b.title ASC';

    $stmt = $pdo->prepare($sql);

    if ($search !== '') {
        $term = '%' . $search . '%';
        $stmt->execute([
            'title_search' => $term,
            'author_search' => $term
        ]);
    } else {
        $stmt->execute();
    }

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getBookById(PDO $pdo, int $id): array|false
{
    $stmt = $pdo->prepare(
        'SELECT id, title, author, isbn, publication_year, number_of_copies
         FROM books WHERE id = :id'
    );
    $stmt->execute(['id' => $id]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($book === false) {
        return false;
    }

    $categories = $pdo->prepare(
        'SELECT category_id FROM book_categories WHERE book_id = :book_id'
    );
    $categories->execute(['book_id' => $id]);
    $book['category_ids'] = array_map(
        'intval',
        $categories->fetchAll(PDO::FETCH_COLUMN)
    );

    return $book;
}

function createBook(
    PDO $pdo,
    string $title,
    string $author,
    string $isbn,
    ?int $publicationYear,
    int $numberOfCopies,
    array $categoryIds
): int {
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare(
            'INSERT INTO books
                (title, author, isbn, publication_year, number_of_copies)
             VALUES
                (:title, :author, :isbn, :publication_year, :number_of_copies)'
        );
        $stmt->execute([
            'title' => $title,
            'author' => $author,
            'isbn' => $isbn,
            'publication_year' => $publicationYear,
            'number_of_copies' => $numberOfCopies
        ]);

        $bookId = (int) $pdo->lastInsertId();
        syncBookCategories($pdo, $bookId, $categoryIds);
        $pdo->commit();

        return $bookId;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function updateBook(
    PDO $pdo,
    int $id,
    string $title,
    string $author,
    string $isbn,
    ?int $publicationYear,
    int $numberOfCopies,
    array $categoryIds
): bool {
    $pdo->beginTransaction();

    try {
        $exists = $pdo->prepare('SELECT id FROM books WHERE id = :id FOR UPDATE');
        $exists->execute(['id' => $id]);

        if ($exists->fetchColumn() === false) {
            $pdo->rollBack();
            return false;
        }

        $stmt = $pdo->prepare(
            'UPDATE books
             SET title = :title,
                 author = :author,
                 isbn = :isbn,
                 publication_year = :publication_year,
                 number_of_copies = :number_of_copies
             WHERE id = :id'
        );
        $stmt->execute([
            'title' => $title,
            'author' => $author,
            'isbn' => $isbn,
            'publication_year' => $publicationYear,
            'number_of_copies' => $numberOfCopies,
            'id' => $id
        ]);

        syncBookCategories($pdo, $id, $categoryIds);
        $pdo->commit();

        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function deleteBook(PDO $pdo, int $id): int
{
    $stmt = $pdo->prepare('DELETE FROM books WHERE id = :id');
    $stmt->execute(['id' => $id]);
    return $stmt->rowCount();
}

/*
 * Members
 */
function getAllMembers(PDO $pdo, string $search = ''): array
{
    $sql = 'SELECT id, first_name, last_name, email, phone, registration_date, status
            FROM members';

    if ($search !== '') {
        $sql .= ' WHERE first_name LIKE :first_name
                  OR last_name LIKE :last_name
                  OR email LIKE :email';
    }

    $sql .= ' ORDER BY last_name, first_name';
    $stmt = $pdo->prepare($sql);

    if ($search !== '') {
        $term = '%' . $search . '%';
        $stmt->execute([
            'first_name' => $term,
            'last_name' => $term,
            'email' => $term
        ]);
    } else {
        $stmt->execute();
    }

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getMemberById(PDO $pdo, int $id): array|false
{
    $stmt = $pdo->prepare('SELECT * FROM members WHERE id = :id');
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function createMember(
    PDO $pdo,
    string $firstName,
    string $lastName,
    string $email,
    ?string $phone
): int {
    $stmt = $pdo->prepare(
        'INSERT INTO members
            (first_name, last_name, email, phone, registration_date)
         VALUES
            (:first_name, :last_name, :email, :phone, CURRENT_DATE)'
    );
    $stmt->execute([
        'first_name' => $firstName,
        'last_name' => $lastName,
        'email' => $email,
        'phone' => $phone
    ]);

    return (int) $pdo->lastInsertId();
}

function updateMember(
    PDO $pdo,
    int $id,
    string $firstName,
    string $lastName,
    string $email,
    ?string $phone,
    string $status
): int {
    $stmt = $pdo->prepare(
        'UPDATE members
         SET first_name = :first_name,
             last_name = :last_name,
             email = :email,
             phone = :phone,
             status = :status
         WHERE id = :id'
    );
    $stmt->execute([
        'first_name' => $firstName,
        'last_name' => $lastName,
        'email' => $email,
        'phone' => $phone,
        'status' => $status,
        'id' => $id
    ]);

    return $stmt->rowCount();
}

function deleteMember(PDO $pdo, int $id): int
{
    $stmt = $pdo->prepare('DELETE FROM members WHERE id = :id');
    $stmt->execute(['id' => $id]);
    return $stmt->rowCount();
}

/*
 * Categories
 */
function getAllCategories(PDO $pdo): array
{
    $stmt = $pdo->prepare(
        'SELECT id, label, description FROM categories ORDER BY label'
    );
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function createCategory(PDO $pdo, string $label, ?string $description): int
{
    $stmt = $pdo->prepare(
        'INSERT INTO categories (label, description)
         VALUES (:label, :description)'
    );
    $stmt->execute([
        'label' => $label,
        'description' => $description
    ]);

    return (int) $pdo->lastInsertId();
}

function updateCategory(
    PDO $pdo,
    int $id,
    string $label,
    ?string $description
): int {
    $stmt = $pdo->prepare(
        'UPDATE categories
         SET label = :label, description = :description
         WHERE id = :id'
    );
    $stmt->execute([
        'label' => $label,
        'description' => $description,
        'id' => $id
    ]);

    return $stmt->rowCount();
}

function deleteCategory(PDO $pdo, int $id): int
{
    $stmt = $pdo->prepare('DELETE FROM categories WHERE id = :id');
    $stmt->execute(['id' => $id]);
    return $stmt->rowCount();
}

/*
 * Loans and returns
 */
function getAllLoans(PDO $pdo, string $status = 'all'): array
{
    $where = '';

    if ($status === 'open') {
        $where = 'WHERE l.actual_return_date IS NULL';
    } elseif ($status === 'returned') {
        $where = 'WHERE l.actual_return_date IS NOT NULL';
    } elseif ($status === 'overdue') {
        $where = 'WHERE l.actual_return_date IS NULL
                  AND l.expected_return_date < CURRENT_DATE';
    }

    $sql = "
        SELECT
            l.id,
            l.loan_date,
            l.expected_return_date,
            l.actual_return_date,
            m.id AS member_id,
            CONCAT(m.first_name, ' ', m.last_name) AS member_name,
            b.id AS book_id,
            b.title AS book_title,
            CASE
                WHEN l.actual_return_date IS NOT NULL THEN 'returned'
                WHEN l.expected_return_date < CURRENT_DATE THEN 'overdue'
                ELSE 'open'
            END AS loan_status
        FROM loans l
        INNER JOIN members m ON m.id = l.member_id
        INNER JOIN books b ON b.id = l.book_id
        {$where}
        ORDER BY l.loan_date DESC, l.id DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function createLoan(
    PDO $pdo,
    int $memberId,
    int $bookId,
    int $loanDurationDays = 14
): int {
    if ($loanDurationDays < 1 || $loanDurationDays > 90) {
        throw new InvalidArgumentException(
            'Loan duration must be between 1 and 90 days.'
        );
    }

    $pdo->beginTransaction();

    try {
        $member = $pdo->prepare(
            'SELECT status FROM members WHERE id = :id FOR UPDATE'
        );
        $member->execute(['id' => $memberId]);
        $memberStatus = $member->fetchColumn();

        if ($memberStatus === false) {
            throw new DomainException('The selected member does not exist.');
        }

        if ($memberStatus !== 'active') {
            throw new DomainException(
                'This member is suspended and cannot borrow books.'
            );
        }

        $book = $pdo->prepare(
            'SELECT number_of_copies FROM books WHERE id = :id FOR UPDATE'
        );
        $book->execute(['id' => $bookId]);
        $totalCopies = $book->fetchColumn();

        if ($totalCopies === false) {
            throw new DomainException('The selected book does not exist.');
        }

        $borrowed = $pdo->prepare(
            'SELECT COUNT(*)
             FROM loans
             WHERE book_id = :book_id
               AND actual_return_date IS NULL'
        );
        $borrowed->execute(['book_id' => $bookId]);

        if ((int) $borrowed->fetchColumn() >= (int) $totalCopies) {
            throw new DomainException('No available copy of this book.');
        }

        $loanDate = new DateTimeImmutable('today');
        $returnDate = $loanDate->add(
            new DateInterval('P' . $loanDurationDays . 'D')
        );

        $insert = $pdo->prepare(
            'INSERT INTO loans
                (loan_date, expected_return_date, member_id, book_id)
             VALUES
                (:loan_date, :expected_return_date, :member_id, :book_id)'
        );
        $insert->execute([
            'loan_date' => $loanDate->format('Y-m-d'),
            'expected_return_date' => $returnDate->format('Y-m-d'),
            'member_id' => $memberId,
            'book_id' => $bookId
        ]);

        $loanId = (int) $pdo->lastInsertId();
        $pdo->commit();

        return $loanId;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function markLoanReturned(PDO $pdo, int $loanId): bool
{
    $stmt = $pdo->prepare(
        'UPDATE loans
         SET actual_return_date = CURRENT_DATE
         WHERE id = :id
           AND actual_return_date IS NULL'
    );
    $stmt->execute(['id' => $loanId]);

    return $stmt->rowCount() === 1;
}

/*
 * Dashboard statistics
 */
function getDashboardStats(PDO $pdo): array
{
    $stmt = $pdo->prepare("
        SELECT
            (SELECT COUNT(*) FROM books) AS total_books,
            (SELECT COUNT(*) FROM members) AS total_members,
            (SELECT COUNT(*) FROM categories) AS total_categories,
            (
                SELECT COUNT(*)
                FROM loans
                WHERE actual_return_date IS NULL
            ) AS active_loans,
            (
                SELECT COUNT(*)
                FROM loans
                WHERE actual_return_date IS NULL
                  AND expected_return_date < CURRENT_DATE
            ) AS overdue_loans
    ");
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
