<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/header.php';
require_login();

$userId = (int)$_SESSION['user_id'];
$user = get_user_by_id($pdo, $userId);

$ordersStmt = $pdo->prepare('SELECT id,total_price,status,created_at FROM orders WHERE user_id = :uid ORDER BY created_at DESC LIMIT 20');
$ordersStmt->execute([':uid' => $userId]);
$orders = $ordersStmt->fetchAll();

?>

<section class="section">
  <div class="container">
    <div class="section-title"><h2>My profile</h2><span class="muted">Orders & account</span></div>

    <div class="profile-grid">
      <div class="panel">
        <div style="font-weight:900; font-size:18px; margin-bottom:8px;">Account</div>
        <div class="muted">Name</div>
        <div style="font-weight:900; margin-bottom:14px;"> <?php echo e((string)($user['fullname'] ?? $_SESSION['fullname'] ?? '')); ?></div>
        <div class="muted">Email</div>
        <div style="font-weight:900; margin-bottom:14px;"> <?php echo e((string)($user['email'] ?? $_SESSION['user_email'] ?? '')); ?></div>
        <a class="btn btn-ghost" href="/Nike_clone/wishlist.php">Wishlist</a>
      </div>

      <div class="panel">
        <div style="font-weight:900; font-size:18px; margin-bottom:10px;">Recent orders</div>
        <?php if (empty($orders)): ?>
          <div class="notice">No orders yet.</div>
        <?php else: ?>
          <table class="table">
            <thead><tr><th>Order</th><th>Status</th><th>Total</th><th>Date</th></tr></thead>
            <tbody>
              <?php foreach($orders as $o): ?>
                <tr>
                  <td>#<?php echo (int)$o['id']; ?></td>
                  <td><?php echo e((string)$o['status']); ?></td>
                  <td>₱<?php echo number_format((float)$o['total_price'],2); ?></td>
                  <td><?php echo e((string)substr((string)$o['created_at'],0,10)); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>


