<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/header.php';
require_login();

$userId = (int)$_SESSION['user_id'];

// Load cart
$items = cart_get_items($pdo, $userId);

$grand = 0.0;
foreach($items as $it){ $grand += ((int)$it['quantity']) * ((float)$it['price']); }

$notice = null;
if (($items && empty($items)) || empty($items)) {
  $notice = 'Your cart is empty.';
}

?>

<section class="section">
  <div class="container">
    <div class="section-title"><h2>Checkout</h2><span class="muted">Secure placeholder flow</span></div>

    <div class="checkout-grid" style="display:grid; grid-template-columns: 1.1fr .9fr; gap:18px; align-items:start;">
      <div>
        <div class="panel">
          <div style="font-weight:900; margin-bottom:12px;">Order summary</div>
          <?php if (empty($items)): ?>
            <div class="notice"><?php echo e($notice ?? 'Empty cart'); ?></div>
            <a class="btn" href="/Nike_clone/shop.php">Shop now</a>
          <?php else: ?>
            <table class="table">
              <thead>
                <tr><th>Item</th><th>Qty</th><th>Total</th></tr>
              </thead>
              <tbody>
                <?php foreach($items as $it): ?>
                  <?php $line = ((int)$it['quantity']) * ((float)$it['price']); ?>
                  <tr>
                    <td>
                      <div style="display:flex; gap:12px; align-items:center;">
                        <img src="/Nike_clone/assets/images/<?php echo e((string)$it['image']); ?>" alt="" style="width:56px; height:40px; object-fit:cover; border-radius:10px; border:1px solid var(--line);"/>
                        <div>
                          <div style="font-weight:900;"><?php echo e((string)$it['name']); ?></div>
<div class="muted" style="font-size:13px;">₱<?php echo number_format((float)$it['price'],2); ?></div>
                        </div>
                      </div>
                    </td>
                    <td><?php echo (int)$it['quantity']; ?></td>
<td>₱<?php echo number_format((float)$line,2); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </div>
      </div>

      <aside>
        <div class="panel sticky-top" style="top:96px;">
          <div style="font-weight:900; margin-bottom:12px;">Total</div>
<div style="font-size:26px; font-weight:900;">₱<?php echo number_format((float)$grand,2); ?></div>
          <div class="muted" style="margin:8px 0 14px;">Placeholder payments (no external gateway).</div>

          <?php if (!empty($items)): ?>
            <form method="post" action="/Nike_clone/api/checkout_place.php">
              <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>"/>
              <button class="btn" type="submit" style="width:100%;">Place order</button>
            </form>
          <?php endif; ?>

          <div class="notice" style="margin-top:14px;">
            By placing an order you agree to placeholder terms.
          </div>
        </div>
      </aside>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

