<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = require dirname(__DIR__, 2) . '/bootstrap.php';

    $repository = new App\Repositories\BookRepository($pdo);

    $books = array_map(
        static function (App\Models\Book $book): array {
            return [
                'id' => $book->getId(),
                'title' => $book->getTitle(),
                'author' => $book->getAuthor(),
                'isbn' => $book->getIsbn(),
                'year' => $book->getPublicationYear(),
                'category' => 'Uncategorized',
                'copies' => $book->getNumberOfCopies(),
                'borrowed' => 0,
                'available' => $book->getNumberOfCopies()
            ];
        },
        $repository->findAll()
    );

    echo json_encode(
        ['data' => $books],
        JSON_THROW_ON_ERROR
    );

} catch (Throwable $error) {
    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to load books.'
    ]);
}