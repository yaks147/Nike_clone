<?php
declare(strict_types=1);

// Central PDO connection (native PHP)

$DB_HOST = 'localhost';
$DB_NAME = 'nike_clone';
$DB_USER = 'root';
$DB_PASS = '';

$dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // In production, log $e->getMessage() instead of displaying.
    http_response_code(500);
    echo 'Database connection failed.';
    exit;
}

