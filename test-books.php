<?php

declare(strict_types=1);

require __DIR__ . '/app/Core/Database.php';
require __DIR__ . '/app/Models/Book.php';

try {
    // Create database connection
    $database = new Database();
    $pdo = $database->getConnection();

    // Inject PDO into Book Model
    $bookModel = new Book($pdo);

    // Test 1: Retrieve all books
    echo "=== ALL BOOKS ===" . PHP_EOL;
    print_r($bookModel->all());

    // Test 2: Find existing book
    echo "=== FIND BOOK ===" . PHP_EOL;
    print_r($bookModel->find(1));

    // Test 3: Find non-existing book
    echo "=== BOOK NOT FOUND ===" . PHP_EOL;
    var_dump($bookModel->find(99999));

} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}