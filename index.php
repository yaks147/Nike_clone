<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/header.php';

// Featured products, trending, sale, categories
$featured = $pdo->query('SELECT id,name,category,price,description,image,stock,featured FROM products WHERE featured = 1 ORDER BY created_at DESC LIMIT 8')->fetchAll();
$trending = $pdo->query('SELECT id,name,category,price,image,stock,featured FROM products ORDER BY created_at DESC LIMIT 8')->fetchAll();
$sale = $pdo->query('SELECT id,name,category,price,image,stock,featured FROM products ORDER BY price ASC LIMIT 4')->fetchAll();
$categories = $pdo->query('SELECT id,name FROM categories ORDER BY name ASC')->fetchAll();

?>

<section class="hero">
  <div class="container hero-inner">
    <div class="hero-grid">
      <div>
        <div class="kicker">Built for speed. Styled for everyday.</div>
        <div class="h1">Premium performance essentials</div>
        <div class="lead">Minimal design. Athletic energy. Shop placeholder gear inspired by modern sports retail.</div>
        <div class="hero-actions">
          <a class="btn" href="/Nike_clone/shop.php">Shop now</a>
          <a class="btn btn-ghost" href="/Nike_clone/wishlist.php">View wishlist</a>
        </div>
      </div>
      <div class="hero-card fade-in">
        <div class="section-title" style="margin-bottom:10px;">
          <h2 style="font-size:18px;">Featured drops</h2>
          <span class="muted">Fresh picks</span>
        </div>
        <div class="grid" style="grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px;">
          <?php foreach(($featured ?: []) as $p): ?>
            <a class="card" href="/Nike_clone/product.php?id=<?php echo (int)$p['id']; ?>" style="text-align:left;">
              <div class="card-media"><img alt="" src="/Nike_clone/assets/images/<?php echo e((string)$p['image']); ?>"/></div>
              <div class="card-body">
<span class="price">₱<?php echo number_format((float)$p['price'],2); ?></span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>Featured carousel</h2>
      <span class="muted">Swipe/scroll</span>
    </div>
    <div class="grid" style="grid-auto-flow: column; overflow:auto; grid-template-columns:none; grid-auto-columns:minmax(250px,1fr);">
      <?php foreach(($featured ?: []) as $p): ?>
        <div class="card fade-in">
          <div class="card-media"><img alt="" src="/Nike_clone/assets/images/<?php echo e((string)$p['image']); ?>"/></div>
          <div class="card-body">
            <div class="card-top">
              <h3><?php echo e((string)$p['name']); ?></h3>
              <span class="price">₱<?php echo number_format((float)$p['price'],2); ?></span>
            </div>
            <p><?php echo e((string)$p['description']); ?></p>
            <div class="card-actions">
              <a class="btn" href="/Nike_clone/product.php?id=<?php echo (int)$p['id']; ?>">Quick view</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>Trending</h2>
      <span class="muted">Popular right now</span>
    </div>
    <div class="grid">
      <?php foreach(($trending ?: []) as $p): ?>
        <div class="card fade-in">
          <a href="/Nike_clone/product.php?id=<?php echo (int)$p['id']; ?>">
            <div class="card-media"><img alt="" src="/Nike_clone/assets/images/<?php echo e((string)$p['image']); ?>"/></div>
            <div class="card-body">
              <div class="card-top">
                <h3><?php echo e((string)$p['name']); ?></h3>
                <span class="price">₱<?php echo number_format((float)$p['price'],2); ?></span>
              </div>
              <p><?php echo e((string)$p['category']); ?></p>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>Sale picks</h2>
      <span class="muted">Best value</span>
    </div>
    <div class="grid" style="grid-template-columns: repeat(4, minmax(0, 1fr));">
      <?php foreach(($sale ?: []) as $p): ?>
        <div class="card fade-in">
          <a href="/Nike_clone/product.php?id=<?php echo (int)$p['id']; ?>">
            <div class="card-media"><img alt="" src="/Nike_clone/assets/images/<?php echo e((string)$p['image']); ?>"/></div>
            <div class="card-body">
              <div class="card-top"><h3><?php echo e((string)$p['name']); ?></h3><span class="price">₱<?php echo number_format((float)$p['price'],2); ?></span></div>
              <p><?php echo e((string)$p['category']); ?></p>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>Newsletter</h2>
      <span class="muted">Get early access</span>
    </div>
    <div class="panel fade-in" style="display:flex; align-items:center; justify-content:space-between; gap:14px;">
      <div>
        <div style="font-weight:900; font-size:18px;">Pulse updates</div>
        <div class="muted">Join for placeholder offers and product launches.</div>
      </div>
      <form class="form" style="flex-direction:row; align-items:center; max-width:520px; width:100%;" onsubmit="return false;">
        <div class="field" style="flex:1; margin:0;">
          <label>Email</label>
          <input type="email" required placeholder="you@example.com"/>
        </div>
        <button class="btn" type="submit" style="white-space:nowrap;">Subscribe</button>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

