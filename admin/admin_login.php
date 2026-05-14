<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/header.php';

// Admin-only login page (separate from main login.php)
// - Accepts email + password
// - If user is_admin=1, it creates the same session keys as login.php

$error = null;

if (!empty($_POST)) {
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');

    $csrf = $_POST['csrf'] ?? null;
    csrf_verify($csrf);

    $stmt = $pdo->prepare('SELECT id, fullname, email, password, is_admin FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && (int)$user['is_admin'] === 1 && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['fullname'] = (string)$user['fullname'];
        $_SESSION['user_email'] = (string)$user['email'];
        $_SESSION['is_admin'] = true;

        header('Location: /Nike_clone/admin/dashboard.php');
        exit;
    }

    $error = 'Invalid admin email or password.';
}

?>

<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>Admin Login</h2>
      <span class="muted">Admins only</span>
    </div>

    <div class="panel" style="max-width:480px; margin:auto;">
      <?php if ($error): ?><div class="notice"><?php echo e($error); ?></div><?php endif; ?>

      <form class="form" method="post" action="/Nike_clone/admin/admin_login.php">
        <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>"/>

        <div class="field">
          <label>Email</label>
          <input type="email" name="email" required placeholder="admin@example.com"/>
        </div>

        <div class="field">
          <label>Password</label>
          <input type="password" name="password" required placeholder="••••••••"/>
        </div>

        <button class="btn" type="submit">Login as admin</button>

        <div class="muted" style="font-size:13px; margin-top:6px;">
          <a href="/Nike_clone/login.php">User login</a>
        </div>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

