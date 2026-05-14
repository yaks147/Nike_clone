<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$searchQuery = $_GET['q'] ?? '';
$cartCount = 0;
$profileName = null;

if (!empty($_SESSION['user_id'])) {
    $cartCount = get_cart_count($pdo, (int)$_SESSION['user_id']);
    $profileName = (string)($_SESSION['fullname'] ?? 'Profile');
}

$csrf = csrf_token();

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Nike</title>
  <link rel="stylesheet" href="/Nike_clone/assets/css/style.css"/>
  <meta name="theme-color" content="#0a0a0a"/>

</head>
<body>
<header class="site-header">


  <div class="container nav">
    <a class="brand" href="/Nike_clone/index.php" style="display:flex;align-items:center;gap:10px;">
      <img src="/Nike_clone/assets/images/Nike.png" alt="Logo" style="height:26px;width:auto;object-fit:contain;"/>
      <span>NIKE</span>
    </a>




    <form class="nav-search" action="/Nike_clone/shop.php" method="get" role="search">
      <input type="text" name="q" placeholder="Search shoes, kits..." value="<?php echo e((string)$searchQuery); ?>"/>
      <button type="submit" aria-label="Search">⌕</button>
    </form>

    <div class="nav-actions">
      <a class="icon-btn" href="/Nike_clone/cart.php" aria-label="Cart">
        <span class="icon">🛒</span>
        <span class="badge"><?php echo (int)$cartCount; ?></span>
      </a>

      <div class="profile">
        <?php if ($profileName): ?>
          <button class="profile-btn" type="button"><?php echo e($profileName); ?></button>
          <div class="profile-menu">
            <a href="/Nike_clone/profile.php">My Profile</a>
            <a href="/Nike_clone/wishlist.php">Wishlist</a>
            <a href="/Nike_clone/logout.php">Logout</a>
          </div>
        <?php else: ?>
          <a class="btn btn-ghost" href="/Nike_clone/login.php">Login</a>
          <a class="btn btn-ghost" href="/Nike_clone/register.php">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</header>

<main>
  <input type="hidden" id="csrf_token" value="<?php echo e($csrf); ?>"/>
  <script>
    // profile dropdown
    document.addEventListener('click', (e) => {
      const btn = document.querySelector('.profile-btn');
      const menu = document.querySelector('.profile-menu');
      if (!btn || !menu) return;
      if (menu.contains(e.target) || btn.contains(e.target)) return;
      menu.classList.remove('open');
    });
    const btn = document.querySelector('.profile-btn');
    if (btn) btn.addEventListener('click', () => document.querySelector('.profile-menu')?.classList.toggle('open'));
  </script>

