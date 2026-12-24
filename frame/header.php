<?php
require_once __DIR__ . '/../interface/auth.php';
require_once __DIR__ . '/../interface/db.php';
require_once __DIR__ . '/../config.php';

requireLogin();

$user = currentUser();

$total_quantity = 0;

// Get cart total from DATABASE (correct column: user_id)
if (isLoggedIn()) {

    $user_id = $user['id'];

    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(quantity), 0)
        FROM cart
        WHERE user_id = ?
    ");
    $stmt->execute([$user_id]);

    $total_quantity = (int)$stmt->fetchColumn();
}

$showAdminLink = isSeller();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title><?= htmlspecialchars(BMW_SHOP_SITE_NAME, ENT_QUOTES, 'UTF-8') ?> - Header</title>
</head>

<body class="frame-header-body">

<header>
    <div class="header-left">

        <div class="header-logo">
            <?= htmlspecialchars(BMW_SHOP_BRAND_NAME, ENT_QUOTES, 'UTF-8') ?>
        </div>

        <div class="header-user">
            Welcome, <?= htmlspecialchars($user['username'] ?? 'User') ?>
        </div>

    </div>

    <a class="button cart-btn" href="../interface/cart.php" target="contentFrame">
        Cart (<?= $total_quantity ?>)
    </a>
</header>

<nav>
    <ul>
        <li>
            <a href="../index.php" target="_top">Home</a>
        </li>

        <?php if ($showAdminLink): ?>
            <li>
                <a href="../admin/add_product.php" target="contentFrame">
                    Admin Panel
                </a>
            </li>
        <?php endif; ?>

        <li>
            <a href="../interface/logout.php" target="_top">
                Logout
            </a>
        </li>
    </ul>
</nav>

</body>
</html>