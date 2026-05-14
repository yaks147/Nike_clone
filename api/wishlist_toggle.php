<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_login();
require_post();

$userId = (int)$_SESSION['user_id'];
csrf_verify($_POST['csrf'] ?? null);

$productId = (int)($_POST['product_id'] ?? 0);
if ($productId <= 0) { http_response_code(400); echo 'Bad request'; exit; }

wishlist_toggle($pdo, $userId, $productId);

header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/Nike_clone/wishlist.php'));
exit;

