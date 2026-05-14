<?php
declare(strict_types=1);
require __DIR__ . '/../config/db.php';

// One-time script to create/update an admin user with a known password.
// Usage: php scripts/set_admin_password.php

$email = 'admin@example.com';
$plainPassword = 'admin';

$hash = password_hash($plainPassword, PASSWORD_DEFAULT);

// Upsert-like logic using MySQL syntax supported by common MySQL/MariaDB.
// 1) If user exists, update password + set is_admin=1
$stmt = $pdo->prepare('UPDATE users SET password = :pw, is_admin = 1, fullname = COALESCE(fullname, "Admin") WHERE email = :email');
$stmt->execute([':pw' => $hash, ':email' => $email]);

if ($stmt->rowCount() === 0) {
    $stmt = $pdo->prepare('INSERT INTO users (fullname, email, password, is_admin) VALUES (:fullname, :email, :pw, 1)');
    $stmt->execute([':fullname' => 'Admin', ':email' => $email, ':pw' => $hash]);
}

echo "DONE\n";
echo "email=" . $email . "\n";
echo "password=" . $plainPassword . "\n";

