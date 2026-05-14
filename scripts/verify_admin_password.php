<?php
declare(strict_types=1);
require __DIR__ . '/../config/db.php';

$email = 'admin@example.com';
$plain = 'Admin@1234';

$stmt = $pdo->prepare('SELECT id,email,is_admin,password FROM users WHERE email = :email LIMIT 1');
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();

if (!$user) {
    echo "NO_USER\n";
    exit;
}

echo 'is_admin=' . (int)$user['is_admin'] . "\n";

echo password_verify($plain, (string)$user['password']) ? "OK\n" : "NO\n";

