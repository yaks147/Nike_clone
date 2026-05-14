<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/header.php';
require_login();

$userId = (int)$_SESSION['user_id'];

$items = cart_get_items($pdo, $userId);

?>

<section class="section">
  <div class="container">
    <div class="section-title"><h2>Your cart</h2><span class="muted">Review • Checkout</span></div>

    <div class="panel">
      <?php if (empty($items)): ?>
        <div class="notice">Your cart is empty.</div>
        <a class="btn" href="/Nike_clone/shop.php">Browse products</a>
      <?php else: ?>
        <table class="table">
          <thead>
            <tr>
              <th>Product</th>
              <th>Qty</th>
              <th>Price</th>
              <th>Total</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php $grand = 0.0; foreach($items as $it): ?>
              <?php $line = ((int)$it['quantity']) * ((float)$it['price']); $grand += $line; ?>
              <tr>
                <td>
                  <div style="display:flex; gap:12px; align-items:center;">
                    <img src="/Nike_clone/assets/images/<?php echo e((string)$it['image']); ?>" alt="" style="width:56px; height:40px; object-fit:cover; border-radius:10px; border:1px solid var(--line);"/>
                    <div>
                      <div style="font-weight:900;"> <?php echo e((string)$it['name']); ?></div>
                      <div class="muted" style="font-size:13px;">₱<?php echo number_format((float)$it['price'],2); ?></div>
                    </div>
                  </div>
                </td>
                <td>
                  <form method="post" action="/Nike_clone/api/cart_update.php">
                    <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>"/>
                    <input type="hidden" name="product_id" value="<?php echo (int)$it['product_id']; ?>"/>
                    <div class="price-range" style="max-width:220px;">
                      <input type="number" name="quantity" value="<?php echo (int)$it['quantity']; ?>" min="1" max="99"/>
                      <button class="btn" type="submit" style="padding:10px 12px;">Update</button>
                    </div>
                  </form>
                </td>
                <td>₱<?php echo number_format((float)$it['price'],2); ?></td>
                <td>₱<?php echo number_format((float)$line,2); ?></td>
                <td>
                  <form method="post" action="/Nike_clone/api/cart_remove.php">
                    <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>"/>
                    <input type="hidden" name="product_id" value="<?php echo (int)$it['product_id']; ?>"/>
                    <button class="btn btn-ghost" type="submit" style="border-color:rgba(255,255,255,.14);">Remove</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div style="display:flex; justify-content:space-between; gap:14px; align-items:center; margin-top:16px; flex-wrap:wrap;">
          <div>
            <div class="muted" style="font-weight:900; text-transform:uppercase; letter-spacing:.1em; font-size:12px;">Subtotal</div>
            <div style="font-weight:900; font-size:22px;">₱<?php echo number_format((float)$grand,2); ?></div>
          </div>
          <div style="display:flex; gap:10px;">
            <a class="btn btn-ghost" href="/Nike_clone/shop.php">Continue shopping</a>
            <a class="btn" href="/Nike_clone/checkout.php">Checkout</a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>


