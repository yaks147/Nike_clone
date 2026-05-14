<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/header.php';
require_admin();

$products = $pdo->query('SELECT * FROM products ORDER BY created_at DESC LIMIT 200')->fetchAll();
$categories = $pdo->query('SELECT name FROM categories ORDER BY name ASC')->fetchAll();

?>
<section class="section">
  <div class="container">
    <div class="section-title"><h2>Products</h2><span class="muted">Manage inventory</span></div>
    <div class="admin-nav">
      <a href="/Nike_clone/admin/dashboard.php">Dashboard</a>
      <a href="/Nike_clone/admin/products.php">Products</a>
      <a href="/Nike_clone/admin/orders.php">Orders</a>
      <a href="/Nike_clone/admin/users.php">Users</a>
    </div>

    <a class="btn" href="/Nike_clone/admin/add-product.php" style="margin-bottom:14px;">Add product</a>

    <table class="table">
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Featured</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($products as $p): ?>
          <tr>
            <td><?php echo (int)$p['id']; ?></td>
            <td><?php echo e((string)$p['name']); ?></td>
            <td><?php echo e((string)$p['category']); ?></td>
            <td>₱<?php echo number_format((float)$p['price'],2); ?></td>
            <td><?php echo (int)$p['stock']; ?></td>
            <td><?php echo ((int)$p['featured'] === 1) ? 'Yes' : 'No'; ?></td>
            <td style="white-space:nowrap;">
              <a class="btn btn-ghost" href="/Nike_clone/admin/edit-product.php?id=<?php echo (int)$p['id']; ?>">Edit</a>
              <form method="post" action="/Nike_clone/admin/products.php" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>"/>
                <input type="hidden" name="delete_id" value="<?php echo (int)$p['id']; ?>"/>
                <button class="btn btn-ghost" type="submit" style="border-color:rgba(255,255,255,.14);">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php
      if (!empty($_POST['delete_id'] ?? null)) {
        require_post();
        csrf_verify($_POST['csrf'] ?? null);
        $delId = (int)$_POST['delete_id'];
        if ($delId>0){
          $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
          $stmt->execute([':id'=>$delId]);
          header('Location: /Nike_clone/admin/products.php');
          exit;
        }
      }
    ?>

  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>


