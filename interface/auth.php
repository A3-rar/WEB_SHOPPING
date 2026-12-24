<?php
if (session_status() === PHP_SESSION_NONE) {
    $isSecure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isSecure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/* =========================
   BASE HELPERS
========================= */

function appBasePath(): string {
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $scriptDir = str_replace('\\', '/', dirname($scriptName));

    if ($scriptDir === '/' || $scriptDir === '.') {
        return '/';
    }

    foreach (['/frame', '/admin', '/api', '/interface'] as $subdir) {
        if (substr($scriptDir, -strlen($subdir)) === $subdir) {
            $scriptDir = substr($scriptDir, 0, -strlen($subdir));
            break;
        }
    }

    $scriptDir = rtrim($scriptDir, '/');
    return ($scriptDir === '' ? '' : $scriptDir) . '/';
}

function redirectTo(string $path): void {
    header('Location: ' . appBasePath() . ltrim($path, '/'));
    exit;
}

/* =========================
   AUTH STATE
========================= */

function isLoggedIn(): bool {
    return !empty($_SESSION['user']);
}

function currentUser(): ?array {
    return $_SESSION['user'] ?? null;
}

function isSeller(): bool {
    return isLoggedIn() && ($_SESSION['user']['role'] ?? '') === 'seller';
}

function isCustomer(): bool {
    return isLoggedIn() && ($_SESSION['user']['role'] ?? '') === 'customer';
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        redirectTo('login.php');
    }
}

function requireSeller(): void {
    if (!isSeller()) {
        redirectTo('login.php?error=access_denied');
    }
}

/* =========================
   LOGIN / LOGOUT
========================= */

function loginUserFromRow(array $row, string $role): void {
    session_regenerate_id(true);

    $_SESSION['user'] = [
        'id' => (int)$row['id'],
        'email' => $row['email'],
        'username' => $row['username'],
        'role' => $role,
        'company_name' => $row['company_name'] ?? ''
    ];

    // IMPORTANT: explicit IDs for your cart system
    if ($role === 'customer') {
        $_SESSION['customer_id'] = (int)$row['id'];
    }

    if ($role === 'seller') {
        $_SESSION['seller_id'] = (int)$row['id'];
    }
}

function logoutUser(): void {
    $_SESSION = [];
    session_destroy();
}

/* =========================
   CART (REMOVED SESSION CART SYSTEM)
   → NOW PURE DB CART SYSTEM
========================= */

/*
   IMPORTANT:
   We intentionally REMOVE these old functions:
   - getCurrentUserCartKey()
   - getCurrentCart()
   - saveCurrentCart()

   Because your cart is now stored in MySQL:
   cart(customer_id, product_id, quantity)
*/

function isEmailTaken(PDO $pdo, string $email): bool {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return (int)$stmt->fetchColumn() > 0;
}
function isUsernameTaken(PDO $pdo, string $username): bool {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
    $stmt->execute([$username]);
    return (int)$stmt->fetchColumn() > 0;
}

/* =========================
   PASSWORD VERIFY
========================= */

function verifyPassword(string $password, string $hash): bool {
    $info = password_get_info($hash);

    if (($info['algo'] ?? 0) !== 0) {
        return password_verify($password, $hash);
    }

    return hash_equals($hash, $password);
}