<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/header.php';

$error = null;
$success = null;

if (!empty($_POST)) {
    $fullname = trim((string)($_POST['fullname'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $csrf = $_POST['csrf'] ?? null;
    csrf_verify($csrf);

    if ($fullname === '' || $email === '' || $password === '') {
        $error = 'All fields are required.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } else {
        $exists = find_user_by_email($pdo, $email);
        if ($exists) {
            $error = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (fullname, email, password, is_admin) VALUES (:fullname,:email,:password,0)');
            $stmt->execute([':fullname' => $fullname, ':email' => $email, ':password' => $hash]);
            $success = 'Account created. Please login.';
        }
    }
}

?>

<section class="section">
  <div class="container">
    <div class="section-title"><h2>Register</h2><span class="muted">Create an account</span></div>

    <div class="panel" style="max-width:480px; margin:auto;">
      <?php if ($error): ?><div class="notice"><?php echo e($error); ?></div><?php endif; ?>
      <?php if ($success): ?><div class="notice"><?php echo e($success); ?></div><?php endif; ?>

      <form class="form" method="post" action="/Nike_clone/register.php">
        <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>"/>
        <div class="field">
          <label>Full name</label>
          <input type="text" name="fullname" required placeholder="Your name"/>
        </div>
        <div class="field">
          <label>Email</label>
          <input type="email" name="email" required placeholder="you@example.com"/>
        </div>
        <div class="field">
          <label>Password</label>
          <input type="password" name="password" required placeholder="At least 8 characters"/>
        </div>
        <button class="btn" type="submit">Create account</button>
        <div class="muted" style="font-size:13px; margin-top:6px;">
          Already have an account? <a href="/Nike_clone/login.php">Login</a>
        </div>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

