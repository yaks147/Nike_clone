<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/header.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { http_response_code(404); echo 'Not found'; exit; }

$stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();
if (!$product) { http_response_code(404); echo 'Not found'; exit; }

$category = (string)$product['category'];
$relatedStmt = $pdo->prepare('SELECT id,name,category,price,image,stock,featured FROM products WHERE category = :cat AND id != :id ORDER BY created_at DESC LIMIT 4');
$relatedStmt->execute([':cat' => $category, ':id' => $id]);
$related = $relatedStmt->fetchAll();

$inWishlist = false;
if (!empty($_SESSION['user_id'])) {
  $w = $pdo->prepare('SELECT 1 FROM wishlist WHERE user_id = :uid AND product_id = :pid LIMIT 1');
  $w->execute([':uid' => (int)$_SESSION['user_id'], ':pid' => $id]);
  $inWishlist = (bool)$w->fetch();
}

?>

<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>Product</h2>
      <span class="muted">Luxury presentation</span>
    </div>

    <div class="product-page">
      <div class="media-gallery">
        <div class="gallery-main">
          <img data-main-image src="/Nike_clone/assets/images/<?php echo e((string)$product['image']); ?>" alt=""/>
        </div>
        <div class="gallery-thumbs">
          <?php
            // Use same image as placeholders for gallery thumbnails
            $imgs = [$product['image'], $product['image'], $product['image']];
          ?>
          <?php foreach($imgs as $img): ?>
            <div class="thumb" data-thumb="/Nike_clone/assets/images/<?php echo e((string)$img); ?>">
              <img alt="" src="/Nike_clone/assets/images/<?php echo e((string)$img); ?>"/>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div>
        <div class="panel">
          <div class="breadcrumb">/ Shop / <?php echo e((string)$product['category']); ?></div>
          <div style="font-size:28px; font-weight:900; letter-spacing:-.02em; margin:10px 0 10px;">
            <?php echo e((string)$product['name']); ?>
          </div>
          <div style="font-weight:900; font-size:20px;">₱<?php echo number_format((float)$product['price'],2); ?></div>
          <p class="muted" style="margin-top:10px; font-size:14px;"><?php echo e((string)$product['description']); ?></p>

          <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:16px;">
            <?php if (empty($_SESSION['user_id'])): ?>
              <a class="btn" href="/Nike_clone/login.php">Login to add to cart</a>
            <?php else: ?>
              <form method="post" action="/Nike_clone/api/cart_add.php" style="flex:1; min-width:220px;" class="field" >
                <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>"/>
                <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>"/>
                <label style="display:none;">Qty</label>
                <div class="price-range" style="margin-top:6px;">
                  <input type="number" name="quantity" value="1" min="1" max="99" step="1"/>
                  <button class="btn" type="submit" style="width:140px;">Add to cart</button>
                </div>
              </form>
            <?php endif; ?>

            <?php if (empty($_SESSION['user_id'])): ?>
              <a class="btn btn-ghost" href="/Nike_clone/login.php">Wishlist</a>
            <?php else: ?>
              <form method="post" action="/Nike_clone/api/wishlist_toggle.php" class="field" style="min-width:220px;">
                <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>"/>
                <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>"/>
                <button class="btn btn-ghost" type="submit" style="width:100%; border-radius:999px;">
                  <?php echo $inWishlist ? 'Remove from wishlist' : 'Add to wishlist'; ?>
                </button>
              </form>
            <?php endif; ?>
          </div>

          <div class="notice" style="margin-top:16px;">
            Stock: <strong><?php echo (int)$product['stock']; ?></strong>
            <?php if ((int)$product['stock'] <= 0): ?>
              — currently unavailable.
            <?php endif; ?>
          </div>
        </div>

        <?php if (!empty($related)): ?>
          <div style="margin-top:18px;">
            <div class="section-title"><h2 style="font-size:18px;">Related</h2><span class="muted">You may like</span></div>
            <div class="grid" style="grid-template-columns: repeat(2, minmax(0,1fr));">
              <?php foreach($related as $r): ?>
                <div class="card fade-in">
                  <a href="/Nike_clone/product.php?id=<?php echo (int)$r['id']; ?>">
                    <div class="card-media"><img alt="" src="/Nike_clone/assets/images/<?php echo e((string)$r['image']); ?>"/></div>
                    <div class="card-body">
                      <div class="card-top"><h3><?php echo e((string)$r['name']); ?></h3><span class="price">₱<?php echo number_format((float)$r['price'],2); ?></span></div>
                      <p><?php echo e((string)$r['category']); ?></p>
                    </div>
                  </a>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

      </div>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>


