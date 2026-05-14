<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/header.php';
require_admin();

$totalUsers = (int)$pdo->query('SELECT COUNT(*) AS c FROM users')->fetch()['c'];
$totalProducts = (int)$pdo->query('SELECT COUNT(*) AS c FROM products')->fetch()['c'];
$totalOrders = (int)$pdo->query('SELECT COUNT(*) AS c FROM orders')->fetch()['c'];
$revenue = (float)$pdo->query("SELECT COALESCE(SUM(total_price),0) AS s FROM orders WHERE status IN ('paid','completed','pending')")->fetch()['s'];

?>

<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>Admin Dashboard</h2>
      <span class="muted">Analytics (placeholder)</span>
    </div>

    <div class="admin-nav">
      <a href="/Nike_clone/admin/dashboard.php">Dashboard</a>
      <a href="/Nike_clone/admin/products.php">Products</a>
      <a href="/Nike_clone/admin/orders.php">Orders</a>
      <a href="/Nike_clone/admin/users.php">Users</a>
    </div>

    <div class="grid" style="grid-template-columns: repeat(4, minmax(0,1fr));">
      <div class="panel fade-in"><div class="muted" style="font-weight:900; text-transform:uppercase; letter-spacing:.1em; font-size:12px;">Users</div><div style="font-size:28px; font-weight:900; margin-top:8px;"><?php echo $totalUsers; ?></div></div>
      <div class="panel fade-in"><div class="muted" style="font-weight:900; text-transform:uppercase; letter-spacing:.1em; font-size:12px;">Products</div><div style="font-size:28px; font-weight:900; margin-top:8px;"><?php echo $totalProducts; ?></div></div>
      <div class="panel fade-in"><div class="muted" style="font-weight:900; text-transform:uppercase; letter-spacing:.1em; font-size:12px;">Orders</div><div style="font-size:28px; font-weight:900; margin-top:8px;"><?php echo $totalOrders; ?></div></div>
      <div class="panel fade-in"><div class="muted" style="font-weight:900; text-transform:uppercase; letter-spacing:.1em; font-size:12px;">Revenue</div><div style="font-size:28px; font-weight:900; margin-top:8px;">$<?php echo number_format($revenue,2); ?></div></div>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

