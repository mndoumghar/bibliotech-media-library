<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$respond = static function (array $payload, int $status = 200): void {
    http_response_code($status);

    echo json_encode(
        $payload,
        JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
    );

    exit;
};

require_once dirname(__DIR__, 3) . '/auth.php';
requireApiAuthentication();

if (in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['POST', 'PUT', 'DELETE'], true)) {
    requireApiCsrf();
}

try {
    $pdo = require dirname(__DIR__, 2) . '/bootstrap.php';
    $repository = new App\Repositories\BookRepository($pdo);
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($method === 'GET') {
        $books = array_map(
            static fn(App\Models\Book $book): array => [
                'id' => $book->getId(),
                'title' => $book->getTitle(),
                'author' => $book->getAuthor(),
                'isbn' => $book->getIsbn(),
                'year' => $book->getPublicationYear(),
                'categoryId' => $book->getCategoryId(),
                'categoryIds' => $book->getCategoryIds(),
                'category' => $book->getCategory(),
                'copies' => $book->getNumberOfCopies(),
                'borrowed' => $book->getBorrowedCount(),
                'available' => $book->getAvailableCopies()
            ],
            $repository->findAll()
        );

        $respond([
            'data' => $books,
            'meta' => [
                'categories' => $repository->findAllCategories()
            ]
        ]);
    }

    if ($method === 'DELETE') {
        $id = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id < 1) {
            $respond(['error' => 'A valid book ID is required.'], 400);
        }

        if ($repository->findById($id) === null) {
            $respond(['error' => 'Book not found.'], 404);
        }

        if ($repository->hasLoans($id)) {
            $respond([
                'error' => 'This book cannot be deleted because loan history references it.'
            ], 409);
        }

        $repository->delete($id);

        $respond([
            'data' => ['id' => $id],
            'message' => 'Book deleted successfully.'
        ]);
    }

    if (!in_array($method, ['POST', 'PUT'], true)) {
        header('Allow: GET, POST, PUT, DELETE');
        $respond(['error' => 'Method not allowed.'], 405);
    }

    $payload = json_decode(
        (string) file_get_contents('php://input'),
        true,
        512,
        JSON_THROW_ON_ERROR
    );

    if (!is_array($payload)) {
        $respond(['error' => 'A JSON object is required.'], 400);
    }

    $title = is_string($payload['title'] ?? null)
        ? trim($payload['title'])
        : '';
    $author = is_string($payload['author'] ?? null)
        ? trim($payload['author'])
        : '';
    $isbn = is_string($payload['isbn'] ?? null)
        ? trim($payload['isbn'])
        : '';

    if ($title === '' || $author === '' || $isbn === '') {
        $respond([
            'error' => 'Title, author and ISBN are required.'
        ], 422);
    }

    if (strlen($title) > 255 || strlen($author) > 150 || strlen($isbn) > 20) {
        $respond([
            'error' => 'One or more fields exceed the database length limits.'
        ], 422);
    }

    $year = null;
    $yearValue = $payload['publication_year'] ?? null;

    if ($yearValue !== null && $yearValue !== '') {
        $year = filter_var($yearValue, FILTER_VALIDATE_INT);

        if ($year === false || $year < 1 || $year > 9999) {
            $respond([
                'error' => 'Publication year must be a whole number between 1 and 9999.'
            ], 422);
        }
    }

    $copies = filter_var(
        $payload['number_of_copies'] ?? null,
        FILTER_VALIDATE_INT
    );

    if ($copies === false || $copies < 1 || $copies > 65535) {
        $respond([
            'error' => 'Total copies must be a whole number between 1 and 65535.'
        ], 422);
    }

    $categoryValues = $payload['category_ids'] ?? null;

    if ($categoryValues === null) {
        $legacyCategoryId = $payload['category_id'] ?? null;
        $categoryValues = ($legacyCategoryId === null || $legacyCategoryId === '')
            ? []
            : [$legacyCategoryId];
    }

    if (!is_array($categoryValues) || count($categoryValues) > 100) {
        $respond(['error' => 'Choose one or more valid categories.'], 422);
    }

    $categoryIds = [];

    foreach ($categoryValues as $categoryValue) {
        $categoryId = filter_var($categoryValue, FILTER_VALIDATE_INT);

        if ($categoryId === false || $categoryId < 1) {
            $respond(['error' => 'Choose valid categories.'], 422);
        }

        if (!$repository->categoryExists($categoryId)) {
            $respond(['error' => 'One or more selected categories do not exist.'], 422);
        }

        $categoryIds[] = $categoryId;
    }

    $categoryIds = array_values(array_unique($categoryIds));

    if ($method === 'POST') {
        $book = new App\Models\Book(
            $title,
            $author,
            $isbn,
            $year,
            $copies
        );

        $id = $repository->create($book, $categoryIds);

        $respond([
            'data' => ['id' => $id],
            'message' => 'Book created successfully.'
        ], 201);
    }

    $id = filter_var($payload['id'] ?? null, FILTER_VALIDATE_INT);

    if ($id === false || $id < 1) {
        $respond(['error' => 'A valid book ID is required.'], 400);
    }

    $existingBook = $repository->findById($id);

    if ($existingBook === null) {
        $respond(['error' => 'Book not found.'], 404);
    }

    $book = new App\Models\Book(
        $title,
        $author,
        $isbn,
        $year,
        $copies,
        $id
    );

    $repository->update($book, $categoryIds);

    $respond([
        'data' => ['id' => $id],
        'message' => 'Book updated successfully.'
    ]);

} catch (JsonException $error) {
    $respond(['error' => 'The request body contains invalid JSON.'], 400);

} catch (InvalidArgumentException | OutOfBoundsException $error) {
    $respond(['error' => $error->getMessage()], 422);

} catch (PDOException $error) {
    error_log($error->getMessage());

    if ($error->getCode() === '23000') {
        $respond([
            'error' => 'That ISBN already exists or the requested database relation is invalid.'
        ], 409);
    }

    $respond(['error' => 'A database error prevented the book operation.'], 500);

} catch (Throwable $error) {
    error_log($error->getMessage());

    $respond(['error' => 'An unexpected error prevented the book operation.'], 500);
}
