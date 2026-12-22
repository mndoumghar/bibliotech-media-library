<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$result = $pdo->query('SELECT 1')->fetchColumn();

if ((int) $result === 1) {
    echo "Database connection successful!";
}
