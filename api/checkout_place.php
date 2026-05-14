<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_login();
require_post();

$userId = (int)$_SESSION['user_id'];
csrf_verify($_POST['csrf'] ?? null);

// Load cart items with product info
$stmt = $pdo->prepare('SELECT c.product_id, c.quantity, p.stock, p.price FROM cart c JOIN products p ON p.id = c.product_id WHERE c.user_id = :uid');
$stmt->execute([':uid' => $userId]);
$items = $stmt->fetchAll();
if (empty($items)) { http_response_code(409); echo 'Cart empty'; exit; }

// Validate stock
foreach($items as $it){
  $qty = (int)$it['quantity'];
  $stock = (int)$it['stock'];
  if ($stock <= 0 || $qty > $stock) {
    http_response_code(409);
    echo 'Insufficient stock for one or more items.';
    exit;
  }
}

$pdo->beginTransaction();
try {
  // Create order
  $total = 0.0;
  foreach($items as $it){ $total += ((int)$it['quantity']) * ((float)$it['price']); }

  $insOrder = $pdo->prepare('INSERT INTO orders (user_id,total_price,status) VALUES (:uid,:total,\'pending\')');
  $insOrder->execute([':uid' => $userId, ':total' => $total]);
  $orderId = (int)$pdo->lastInsertId();

  $insItem = $pdo->prepare('INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (:oid,:pid,:qty,:price)');
  $updStock = $pdo->prepare('UPDATE products SET stock = stock - :reduce_q WHERE id = :pid AND stock >= :check_q');

  foreach($items as $it){
    $pid = (int)$it['product_id'];
    $qty = (int)$it['quantity'];
    $price = (float)$it['price'];

    $insItem->execute([':oid' => $orderId, ':pid' => $pid, ':qty' => $qty, ':price' => $price]);
    $updStock->execute([
      ':reduce_q' => $qty,
      ':pid'      => $pid,
      ':check_q'  => $qty
    ]);
  }

  // Clear cart
  $delCart = $pdo->prepare('DELETE FROM cart WHERE user_id = :uid');
  $delCart->execute([':uid' => $userId]);

  $pdo->commit();
header('Location: /Nike_clone/profile.php');
  exit;
} catch (Throwable $e) {
  $pdo->rollBack();
  http_response_code(500);
  // In development, it's helpful to see the actual error. 
  // In production, you should log $e->getMessage() to a file instead.
  echo 'Checkout failed: ' . $e->getMessage();
}
