<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/header.php';

$q = trim((string)($_GET['q'] ?? ''));
$category = trim((string)($_GET['category'] ?? ''));
$sort = (string)($_GET['sort'] ?? 'new');
$minPrice = (float)($_GET['min_price'] ?? 0);
$maxPrice = (float)($_GET['max_price'] ?? 100000);

$where = [];
$params = [];

if ($q !== '') {
    $where[] = '(p.name LIKE :q OR p.description LIKE :q OR p.category LIKE :q)';
    $params[':q'] = '%' . $q . '%';
}
if ($category !== '') {
    $where[] = 'p.category = :cat';
    $params[':cat'] = $category;
}
$where[] = 'p.stock > 0';

$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$orderSql = match ($sort) {
    'price_asc' => 'ORDER BY p.price ASC',
    'price_desc' => 'ORDER BY p.price DESC',
    'featured' => 'ORDER BY p.featured DESC, p.created_at DESC',
    default => 'ORDER BY p.created_at DESC'
};

$sql = "SELECT p.* FROM products p {$whereSql} {$orderSql} LIMIT 50";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();


$categories = $pdo->query('SELECT id,name FROM categories ORDER BY name ASC')->fetchAll();

?>

<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>Shop</h2>
      <span class="muted">Search • Filter • Sort</span>
    </div>

    <div class="shop-layout">
      <aside class="filters">
        <div class="panel">
          <div style="font-weight:900; margin-bottom:10px;">Filters</div>
          <form method="get" action="/Nike_clone/shop.php">
            <div class="field">
              <label>Search</label>
              <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="e.g. runner, training"/>
            </div>

            <div class="field">
              <label>Category</label>
              <select name="category">
                <option value="">All</option>
                <?php foreach($categories as $c): ?>
                  <option value="<?php echo e((string)$c['name']); ?>" <?php echo $category===$c['name']?'selected':''; ?>><?php echo e((string)$c['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="field">
              <label>Price range</label>
              <div class="price-range">
                <input type="number" step="0.01" name="min_price" value="<?php echo (string)$minPrice; ?>" placeholder="Min"/>
                <input type="number" step="0.01" name="max_price" value="<?php echo (string)$maxPrice; ?>" placeholder="Max"/>
              </div>
            </div>

            <div class="field">
              <label>Sort</label>
              <select name="sort">
                <option value="new" <?php echo $sort==='new'?'selected':''; ?>>Newest</option>
                <option value="featured" <?php echo $sort==='featured'?'selected':''; ?>>Featured</option>
                <option value="price_asc" <?php echo $sort==='price_asc'?'selected':''; ?>>Price: Low → High</option>
                <option value="price_desc" <?php echo $sort==='price_desc'?'selected':''; ?>>Price: High → Low</option>
              </select>
            </div>

            <button class="btn" type="submit" style="width:100%; margin-top:6px;">Apply</button>
          </form>
        </div>
      </aside>

      <section>
        <div class="grid">
          <?php foreach(($products ?: []) as $p): ?>
            <div class="card fade-in">
              <a href="/Nike_clone/product.php?id=<?php echo (int)$p['id']; ?>">
                <div class="card-media">
                  <img alt="" src="/Nike_clone/assets/images/<?php echo e((string)$p['image']); ?>"/>
                </div>
                <div class="card-body">
                  <div class="card-top">
                    <h3><?php echo e((string)$p['name']); ?></h3>
                    <span class="price">₱<?php echo number_format((float)$p['price'],2); ?></span>
                  </div>
                  <p><?php echo e((string)$p['category']); ?></p>
                </div>
              </a>
              <div class="card-actions" style="padding:0 14px 14px;">
                <a class="btn" href="/Nike_clone/product.php?id=<?php echo (int)$p['id']; ?>">View</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if (empty($products)): ?>
          <div class="notice">No products match your filters.</div>
        <?php endif; ?>
      </section>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

