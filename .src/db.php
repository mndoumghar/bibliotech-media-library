<?php

define('DB_DSN', 'mysql:host=some-mysql;dbname=bibliotech;charset=utf8mb4');
define('DB_USER', 'php-reader');
define('DB_PASSWORD', 'admin');

try {
    $pdo = new PDO(DB_DSN, DB_USER, DB_PASSWORD, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

} catch (PDOException $e) {
    die("Database connection failed",$e);
}


