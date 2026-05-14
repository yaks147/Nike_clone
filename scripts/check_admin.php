<?php
declare(strict_types=1);

require __DIR__ . '/../config/db.php';

$email = 'admin@example.com';
$stmt = $pdo->prepare('SELECT id,email,is_admin,password FROM users WHERE email = :email LIMIT 1');
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();

var_dump($user);

