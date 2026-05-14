<?php
declare(strict_types=1);
require __DIR__ . '/../config/db.php';

$email = 'admin@example.com';
$plain = 'Admin@1234';

$stmt = $pdo->prepare('SELECT password FROM users WHERE email = :email LIMIT 1');
$stmt->execute([':email' => $email]);
$row = $stmt->fetch();

if (!$row) {
    echo "User not found\n";
    exit;
}

echo password_verify($plain, (string)$row['password']) ? "OK\n" : "NO\n";

