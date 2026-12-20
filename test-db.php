<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/Core/Database.php';

try {
    $pdo = App\Core\Database::connect();

    $result = $pdo->query(
        'SELECT DATABASE() AS database_name, VERSION() AS mysql_version'
    )->fetch();

    echo "Connection successful!" . PHP_EOL;
    echo "Database: " . $result['database_name'] . PHP_EOL;
    echo "MySQL: " . $result['mysql_version'] . PHP_EOL;

} catch (Throwable $e) {
    fwrite(STDERR, "Error: " . $e->getMessage() . PHP_EOL);
    exit(1);
}