<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/header.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
if ($id<=0){ http_response_code(404); echo 'Not found'; exit; }

$stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
$stmt->execute([':id'=>$id]);
$product = $stmt->fetch();
if (!$product){ http_response_code(404); echo 'Not found'; exit; }

$categories = $pdo->query('SELECT name FROM categories ORDER BY name ASC')->fetchAll();
$error=null;

function upload_product_image(array $file): string {
  $uploadDir = __DIR__ . '/../assets/images';

  if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    throw new RuntimeException('Image upload failed.');
  }

  $original = (string)($file['name'] ?? '');
  $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));

  $allowed = ['jpg','jpeg','png','webp','gif'];
  if (!in_array($ext, $allowed, true)) {
    throw new RuntimeException('Unsupported image type.');
  }

  $tmpPath = (string)($file['tmp_name'] ?? '');
  if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
    throw new RuntimeException('Invalid upload.');
  }

  $safeExt = $ext === 'jpeg' ? 'jpg' : $ext;
  $filename = 'prod_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $safeExt;
  $dest = $uploadDir . DIRECTORY_SEPARATOR . $filename;

  if (!move_uploaded_file($tmpPath, $dest)) {
    throw new RuntimeException('Could not save uploaded image.');
  }

  return $filename;
}

if (!empty($_POST)) {
  csrf_verify($_POST['csrf'] ?? null);
  $name = trim((string)($_POST['name'] ?? ''));
  $category = trim((string)($_POST['category'] ?? ''));
  $price = (float)($_POST['price'] ?? 0);
  $description = trim((string)($_POST['description'] ?? ''));
  $image = trim((string)($_POST['image'] ?? ''));
  $stock = (int)($_POST['stock'] ?? 0);
  $featured = !empty($_POST['featured']) ? 1 : 0;

  // Keep existing image unless user uploads a new one.
  if (!empty($_FILES['image_file']) && isset($_FILES['image_file']['error']) && $_FILES['image_file']['error'] !== UPLOAD_ERR_NO_FILE) {
    try {
      $image = upload_product_image($_FILES['image_file']);
    } catch (RuntimeException $ex) {
      $error = $ex->getMessage();
    }
  }

  if ($name==='' || $category==='' || $description==='' || $price<0) {
    $error='Please fill all required fields.';
  } else {
    $upd = $pdo->prepare('UPDATE products SET name=:name, category=:cat, price=:price, description=:desc, image=:img, stock=:stock, featured=:featured WHERE id=:id');
    $upd->execute([
      ':name'=>$name,
      ':cat'=>$category,
      ':price'=>$price,
      ':desc'=>$description,
      ':img'=>$image,
      ':stock'=>$stock,
      ':featured'=>$featured,
      ':id'=>$id,
    ]);
    header('Location: /Nike_clone/admin/products.php');
    exit;
  }
}

?>
<section class="section">
  <div class="container">
    <div class="section-title"><h2>Edit product</h2><span class="muted">Admin</span></div>

    <div class="admin-nav">
      <a href="/Nike_clone/admin/dashboard.php">Dashboard</a>
      <a href="/Nike_clone/admin/products.php">Products</a>
      <a href="/Nike_clone/admin/orders.php">Orders</a>
      <a href="/Nike_clone/admin/users.php">Users</a>
    </div>

    <?php if ($error): ?><div class="notice"><?php echo e($error); ?></div><?php endif; ?>

    <div class="panel" style="max-width:720px;">
<form method="post" class="form" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>"/>

        <div class="field">
          <label>Name</label>
          <input name="name" required value="<?php echo e((string)$product['name']); ?>"/>
        </div>

        <div class="field">
          <label>Category</label>
          <select name="category" required>
            <?php foreach($categories as $c):
              $sel = ((string)($c['name'] ?? '') === (string)$product['category']) ? 'selected' : '';
            ?>
              <option value="<?php echo e((string)$c['name']); ?>" <?php echo $sel; ?>><?php echo e((string)$c['name']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label>Price</label>
          <input type="number" step="0.01" name="price" required value="<?php echo e((string)$product['price']); ?>"/>
        </div>

        <div class="field">
          <label>Stock</label>
          <input type="number" name="stock" required value="<?php echo e((string)$product['stock']); ?>"/>
        </div>

        <div class="field">
          <label>Featured</label>
          <select name="featured">
            <option value="0" <?php echo ((int)$product['featured']===0)?'selected':''; ?>>No</option>
            <option value="1" <?php echo ((int)$product['featured']===1)?'selected':''; ?>>Yes</option>
          </select>
        </div>

        <div class="field">
          <label>Description</label>
          <textarea name="description" required><?php echo e((string)$product['description']); ?></textarea>
        </div>

        <div class="field">
          <label>Image filename</label>
          <input name="image" value="<?php echo e((string)$product['image']); ?>"/>
          <div class="muted" style="font-size:12px; margin-top:6px;">Current file. Upload below to replace.</div>
        </div>

        <div class="field">
          <label>Replace product image (optional)</label>
          <input type="file" name="image_file" accept="image/*"/>
          <div class="muted" style="font-size:12px; margin-top:6px;">Accepted: jpg, jpeg, png, webp, gif</div>
        </div>

        <button class="btn" type="submit">Save changes</button>
      </form>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

