<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/header.php';
require_login();

$userId = (int)$_SESSION['user_id'];

$ids = wishlist_get_product_ids($pdo, $userId);
$products = [];
if (!empty($ids)) {
    $in = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id IN (' . $in . ') ORDER BY created_at DESC');
    $stmt->execute($ids);
    $products = $stmt->fetchAll();
}

?>

<section class="section">
  <div class="container">
    <div class="section-title"><h2>Wishlist</h2><span class="muted">Save favorites</span></div>

    <?php if (empty($products)): ?>
      <div class="notice">Your wishlist is empty.</div>
      <a class="btn" href="/Nike_clone/shop.php">Explore products</a>
    <?php else: ?>
      <div class="grid">
        <?php foreach($products as $p): ?>
          <div class="card fade-in">
            <a href="/Nike_clone/product.php?id=<?php echo (int)$p['id']; ?>">
              <div class="card-media"><img alt="" src="/Nike_clone/assets/images/<?php echo e((string)$p['image']); ?>"/></div>
              <div class="card-body">
                <div class="card-top"><h3><?php echo e((string)$p['name']); ?></h3><span class="price">₱<?php echo number_format((float)$p['price'],2); ?></span></div>
                <p><?php echo e((string)$p['category']); ?></p>
              </div>
            </a>
            <div class="card-actions" style="padding:0 14px 14px;">
              <form method="post" action="/Nike_clone/api/wishlist_toggle.php" style="width:100%;">
                <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>"/>
                <input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>"/>
                <button class="btn btn-ghost" type="submit" style="width:100%;">Remove</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>


