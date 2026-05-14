<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/header.php';
require_admin();

$users = $pdo->query('SELECT id,fullname,email,is_admin,created_at FROM users ORDER BY created_at DESC LIMIT 200')->fetchAll();

?>
<section class="section">
  <div class="container">
    <div class="section-title"><h2>Users</h2><span class="muted">Admin management</span></div>
    <div class="admin-nav">
      <a href="/Nike_clone/admin/dashboard.php">Dashboard</a>
      <a href="/Nike_clone/admin/products.php">Products</a>
      <a href="/Nike_clone/admin/orders.php">Orders</a>
      <a href="/Nike_clone/admin/users.php">Users</a>
    </div>

    <table class="table">
      <thead>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Admin</th><th>Date</th></tr>
      </thead>
      <tbody>
        <?php foreach($users as $u): ?>
          <tr>
            <td><?php echo (int)$u['id']; ?></td>
            <td><?php echo e((string)$u['fullname']); ?></td>
            <td><?php echo e((string)$u['email']); ?></td>
            <td><?php echo ((int)$u['is_admin']===1)?'Yes':'No'; ?></td>
            <td><?php echo e(substr((string)$u['created_at'],0,10)); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

