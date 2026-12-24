<?php

declare(strict_types=1);

$required = [
    'DB_HOST',
    'DB_NAME',
    'DB_USER',
    'DB_PASSWORD'
];

foreach ($required as $key) {
    if (getenv($key) === false || getenv($key) === '') {
        throw new RuntimeException(
            "Missing environment variable: {$key}"
        );
    }
}

return [
    'host' => getenv('DB_HOST'),
    'port' => (int) (getenv('DB_PORT') ?: 3306),
    'name' => getenv('DB_NAME'),
    'username' => getenv('DB_USER'),
    'password' => getenv('DB_PASSWORD')
];
