<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__, 3) . '/auth.php';
requireApiAuthentication();

try {
    $pdo = require dirname(__DIR__, 2) . '/bootstrap.php';

    $repository = new App\Repositories\LibraryRepository($pdo);

    echo json_encode(
        ['data' => $repository->findAll()],
        JSON_THROW_ON_ERROR
    );

} catch (Throwable $error) {
    error_log($error->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to load library data.'
    ]);
}