<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$respond = static function (array $payload, int $status = 200): void {
    http_response_code($status);
    echo json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    exit;
};

require_once dirname(__DIR__, 3) . '/auth.php';
requireApiAuthentication();

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if (in_array($method, ['POST', 'PUT', 'DELETE'], true)) {
    requireApiCsrf();
}

try {
    $pdo = require dirname(__DIR__, 2) . '/bootstrap.php';

    if ($method === 'GET') {
        $stmt = $pdo->prepare(
            "SELECT
                id,
                member_id AS memberId,
                book_id AS bookId,
                DATE_FORMAT(loan_date, '%b %d, %Y') AS loanDate,
                DATE_FORMAT(expected_return_date, '%b %d, %Y') AS dueDate,
                COALESCE(DATE_FORMAT(actual_return_date, '%b %d, %Y'), '—') AS returned,
                CASE
                    WHEN actual_return_date IS NOT NULL THEN 'Returned'
                    WHEN expected_return_date < CURRENT_DATE() THEN 'Overdue'
                    ELSE 'Active'
                END AS status
             FROM loans
             ORDER BY loan_date DESC, id DESC"
        );
        $stmt->execute();

        $loans = array_map(
            static fn(array $row): array => [
                ...$row,
                'id' => (int) $row['id'],
                'memberId' => (int) $row['memberId'],
                'bookId' => (int) $row['bookId']
            ],
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
        $respond(['data' => $loans]);
    }

    if ($method === 'POST') {
        $payload = json_decode((string) file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($payload)) {
            $respond(['error' => 'A JSON object is required.'], 400);
        }

        $memberId = filter_var($payload['member_id'] ?? null, FILTER_VALIDATE_INT);
        $bookId = filter_var($payload['book_id'] ?? null, FILTER_VALIDATE_INT);
        $dueDateValue = $payload['expected_return_date'] ?? null;

        if ($memberId === false || $memberId < 1 || $bookId === false || $bookId < 1) {
            $respond(['error' => 'Choose a valid member and book.'], 422);
        }

        if (!is_string($dueDateValue)) {
            $respond(['error' => 'Choose a valid expected return date.'], 422);
        }

        $dueDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dueDateValue);
        $dateErrors = DateTimeImmutable::getLastErrors();
        $today = new DateTimeImmutable('today');

        if (
            $dueDate === false ||
            ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0)) ||
            $dueDate->format('Y-m-d') !== $dueDateValue ||
            $dueDate < $today
        ) {
            $respond(['error' => 'Expected return date must be today or a future date.'], 422);
        }

        $pdo->beginTransaction();

        $memberStmt = $pdo->prepare('SELECT status FROM members WHERE id = :id FOR UPDATE');
        $memberStmt->execute(['id' => $memberId]);
        $member = $memberStmt->fetch(PDO::FETCH_ASSOC);

        if (!$member) {
            $pdo->rollBack();
            $respond(['error' => 'Member not found.'], 404);
        }

        if ($member['status'] !== 'active') {
            $pdo->rollBack();
            $respond(['error' => 'Only active members can borrow books.'], 422);
        }

        $bookStmt = $pdo->prepare('SELECT number_of_copies FROM books WHERE id = :id FOR UPDATE');
        $bookStmt->execute(['id' => $bookId]);
        $book = $bookStmt->fetch(PDO::FETCH_ASSOC);

        if (!$book) {
            $pdo->rollBack();
            $respond(['error' => 'Book not found.'], 404);
        }

        $loanCountStmt = $pdo->prepare(
            'SELECT COUNT(*) FROM loans
             WHERE book_id = :book_id AND actual_return_date IS NULL'
        );
        $loanCountStmt->execute(['book_id' => $bookId]);
        $activeLoans = (int) $loanCountStmt->fetchColumn();

        if ($activeLoans >= (int) $book['number_of_copies']) {
            $pdo->rollBack();
            $respond(['error' => 'No available copy of this book.'], 409);
        }

        $insert = $pdo->prepare(
            'INSERT INTO loans (
                loan_date, expected_return_date, actual_return_date, member_id, book_id
             )
             VALUES (CURRENT_DATE(), :expected_return_date, NULL, :member_id, :book_id)'
        );
        $insert->execute([
            'expected_return_date' => $dueDateValue,
            'member_id' => $memberId,
            'book_id' => $bookId
        ]);

        $id = (int) $pdo->lastInsertId();
        $pdo->commit();
        $respond(['data' => ['id' => $id], 'message' => 'Loan created successfully.'], 201);
    }

    if ($method === 'PUT') {
        $payload = json_decode((string) file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($payload)) {
            $respond(['error' => 'A JSON object is required.'], 400);
        }

        $id = filter_var($payload['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            $respond(['error' => 'A valid loan ID is required.'], 400);
        }

        $update = $pdo->prepare(
            'UPDATE loans SET actual_return_date = CURRENT_DATE()
             WHERE id = :id AND actual_return_date IS NULL'
        );
        $update->execute(['id' => $id]);

        if ($update->rowCount() === 0) {
            $exists = $pdo->prepare('SELECT actual_return_date FROM loans WHERE id = :id');
            $exists->execute(['id' => $id]);
            $actualReturnDate = $exists->fetchColumn();

            if ($actualReturnDate === false) {
                $respond(['error' => 'Loan not found.'], 404);
            }
            $respond(['error' => 'This loan has already been returned.'], 409);
        }

        $respond(['data' => ['id' => $id], 'message' => 'Book return recorded successfully.']);
    }

    if ($method === 'DELETE') {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            $respond(['error' => 'A valid loan ID is required.'], 400);
        }

        $delete = $pdo->prepare('DELETE FROM loans WHERE id = :id');
        $delete->execute(['id' => $id]);

        if ($delete->rowCount() === 0) {
            $respond(['error' => 'Loan not found.'], 404);
        }

        $respond(['data' => ['id' => $id], 'message' => 'Loan deleted successfully.']);
    }

    header('Allow: GET, POST, PUT, DELETE');
    $respond(['error' => 'Method not allowed.'], 405);

} catch (JsonException $error) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $respond(['error' => 'The request body contains invalid JSON.'], 400);
} catch (PDOException $error) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Loans API error: ' . $error->getMessage());
    $respond(['error' => 'A database error prevented the loan operation.'], 500);
} catch (Throwable $error) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Loans API error: ' . $error->getMessage());
    $respond(['error' => 'An unexpected error prevented the loan operation.'], 500);
}
