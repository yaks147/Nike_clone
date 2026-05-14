<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_login();
require_post();

$userId = (int)$_SESSION['user_id'];
$csrf = $_POST['csrf'] ?? null;
csrf_verify($csrf);

$productId = (int)($_POST['product_id'] ?? 0);
$qty = (int)($_POST['quantity'] ?? 1);
if ($productId <= 0 || $qty <= 0) { http_response_code(400); echo 'Bad request'; exit; }

// Basic stock check at action time (checkout will also validate)
$stmt = $pdo->prepare('SELECT stock FROM products WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $productId]);
$prod = $stmt->fetch();
if (!$prod) { http_response_code(404); echo 'Product not found'; exit; }
if ((int)$prod['stock'] <= 0) { http_response_code(409); echo 'Out of stock'; exit; }

cart_add($pdo, $userId, $productId, $qty);

header('Location: /Nike_clone/cart.php');
exit;

