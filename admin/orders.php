<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/header.php';
require_admin();

$orders = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC LIMIT 200')->fetchAll();

?>
<section class="section">
  <div class="container">
    <div class="section-title"><h2>Orders</h2><span class="muted">Manage order status</span></div>
    <div class="admin-nav">
      <a href="/Nike_clone/admin/dashboard.php">Dashboard</a>
      <a href="/Nike_clone/admin/products.php">Products</a>
      <a href="/Nike_clone/admin/orders.php">Orders</a>
      <a href="/Nike_clone/admin/users.php">Users</a>
    </div>

    <table class="table">
      <thead>
        <tr>
          <th>ID</th><th>User</th><th>Total</th><th>Status</th><th>Date</th><th>Items</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($orders as $o): ?>
          <?php
            $u = $pdo->prepare('SELECT fullname,email FROM users WHERE id=:id');
            $u->execute([':id'=>(int)$o['user_id']]);
            $user = $u->fetch();

            $items = $pdo->prepare('SELECT oi.product_id, p.name, oi.quantity, oi.price FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id=:oid');
            $items->execute([':oid'=>(int)$o['id']]);
            $lineItems = $items->fetchAll();
          ?>
          <tr>
            <td>#<?php echo (int)$o['id']; ?></td>
            <td><?php echo e((string)($user['email'] ?? '')); ?></td>
            <td>$<?php echo number_format((float)$o['total_price'],2); ?></td>
            <td>
              <form method="post" action="/Nike_clone/admin/orders.php" style="display:flex; gap:8px; align-items:center;">
                <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>"/>
                <input type="hidden" name="order_id" value="<?php echo (int)$o['id']; ?>"/>
                <select name="status" onchange="this.form.submit()">
                  <?php foreach(['pending','paid','completed','cancelled'] as $st): ?>
                    <option value="<?php echo e($st); ?>" <?php echo ((string)$o['status']===$st)?'selected':''; ?>><?php echo e($st); ?></option>
                  <?php endforeach; ?>
                </select>
              </form>
            </td>
            <td><?php echo e(substr((string)$o['created_at'],0,10)); ?></td>
            <td>
              <?php if (!empty($lineItems)): ?>
                <ul style="margin:0; padding-left:16px;">
                  <?php foreach($lineItems as $li): ?>
                    <li><?php echo e((string)$li['name']); ?> ×<?php echo (int)$li['quantity']; ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php
      if (!empty($_POST['order_id'] ?? null)) {
        require_post();
        csrf_verify($_POST['csrf'] ?? null);
        $orderId = (int)$_POST['order_id'];
        $status = (string)($_POST['status'] ?? 'pending');
        $allowed = ['pending','paid','completed','cancelled'];
        if ($orderId>0 && in_array($status,$allowed,true)) {
          $upd = $pdo->prepare('UPDATE orders SET status=:st WHERE id=:id');
          $upd->execute([':st'=>$status, ':id'=>$orderId]);
        }
        header('Location: /Nike_clone/admin/orders.php');
        exit;
      }
    ?>

  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

