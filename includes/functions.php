<?php
declare(strict_types=1);



if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

// Safety: some pages may accidentally call shop query with missing PDO.
// Ensure a PDO instance is available to callers.
if (!isset($pdo) || !($pdo instanceof PDO)) {
    // Fallback should never trigger if config/db.php is correct.
    throw new RuntimeException('PDO connection not initialized.');
}


function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        // Keep relative paths working both from root and nested admin pages.
        header('Location: /Nike_clone/login.php');
        exit;
    }
}


function require_admin(): void {
    require_login();
    if (empty($_SESSION['is_admin'])) {
        http_response_code(403);
        echo 'Forbidden';
        exit;
    }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string)$_SESSION['csrf_token'];
}

function csrf_verify(?string $token): void {
    if (!$token || empty($_SESSION['csrf_token']) || !hash_equals((string)$_SESSION['csrf_token'], $token)) {
        http_response_code(400);
        echo 'Invalid CSRF token.';
        exit;
    }
}

function get_cart_count(PDO $pdo, int $user_id): int {
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity),0) AS cnt FROM cart WHERE user_id = :uid');
    $stmt->execute([':uid' => $user_id]);
    $row = $stmt->fetch();
    return (int)($row['cnt'] ?? 0);
}

function cart_get_items(PDO $pdo, int $user_id): array {
    $stmt = $pdo->prepare('SELECT c.product_id, c.quantity, p.name, p.price, p.image FROM cart c JOIN products p ON p.id = c.product_id WHERE c.user_id = :uid');
    $stmt->execute([':uid' => $user_id]);
    return $stmt->fetchAll();
}

function wishlist_get_product_ids(PDO $pdo, int $user_id): array {
    $stmt = $pdo->prepare('SELECT product_id FROM wishlist WHERE user_id = :uid');
    $stmt->execute([':uid' => $user_id]);
    return array_map(fn($r) => (int)$r['product_id'], $stmt->fetchAll());
}

function cart_add(PDO $pdo, int $user_id, int $product_id, int $qty): void {
    // Upsert with stock limit handled at checkout.
    $stmt = $pdo->prepare('SELECT quantity FROM cart WHERE user_id = :uid AND product_id = :pid');
    $stmt->execute([':uid' => $user_id, ':pid' => $product_id]);
    $row = $stmt->fetch();

    if ($row) {
        $stmt = $pdo->prepare('UPDATE cart SET quantity = quantity + :q WHERE user_id = :uid AND product_id = :pid');
        $stmt->execute([':q' => $qty, ':uid' => $user_id, ':pid' => $product_id]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (:uid, :pid, :q)');
        $stmt->execute([':uid' => $user_id, ':pid' => $product_id, ':q' => $qty]);
    }
}

function cart_set_qty(PDO $pdo, int $user_id, int $product_id, int $qty): void {
    if ($qty <= 0) {
        cart_remove($pdo, $user_id, $product_id);
        return;
    }
    $stmt = $pdo->prepare('UPDATE cart SET quantity = :q WHERE user_id = :uid AND product_id = :pid');
    $stmt->execute([':q' => $qty, ':uid' => $user_id, ':pid' => $product_id]);
}

function cart_remove(PDO $pdo, int $user_id, int $product_id): void {
    $stmt = $pdo->prepare('DELETE FROM cart WHERE user_id = :uid AND product_id = :pid');
    $stmt->execute([':uid' => $user_id, ':pid' => $product_id]);
}

function wishlist_toggle(PDO $pdo, int $user_id, int $product_id): bool {
    // Returns true if added, false if removed
    $stmt = $pdo->prepare('SELECT id FROM wishlist WHERE user_id = :uid AND product_id = :pid');
    $stmt->execute([':uid' => $user_id, ':pid' => $product_id]);
    $row = $stmt->fetch();

    if ($row) {
        $stmt = $pdo->prepare('DELETE FROM wishlist WHERE user_id = :uid AND product_id = :pid');
        $stmt->execute([':uid' => $user_id, ':pid' => $product_id]);
        return false;
    }

    $stmt = $pdo->prepare('INSERT INTO wishlist (user_id, product_id) VALUES (:uid, :pid)');
    $stmt->execute([':uid' => $user_id, ':pid' => $product_id]);
    return true;
}

function find_user_by_email(PDO $pdo, string $email): ?array {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function get_user_by_id(PDO $pdo, int $user_id): ?array {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $user_id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function require_post(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        http_response_code(405);
        echo 'Method Not Allowed';
        exit;
    }
}

