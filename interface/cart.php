<?php
require_once __DIR__ . '/auth.php';
requireLogin();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../config.php';

$user = currentUser();
$user_id = $user['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_id'])) {

    $remove_id = (int) $_POST['remove_id'];

    $stmt = $pdo->prepare("
        DELETE FROM cart 
        WHERE user_id = ? AND product_id = ?
    ");
    $stmt->execute([$user_id, $remove_id]);

    header("Location: cart.php");
    exit;
}

/* =========================
   LOAD CART ITEMS
========================= */
$stmt = $pdo->prepare("
    SELECT 
        c.product_id,
        c.quantity,
        p.name,
        p.price,
        p.image,
        p.stock,
        u.company_name
    FROM cart c
    JOIN products p ON c.product_id = p.id
    JOIN users u ON p.seller_id = u.id
    WHERE c.user_id = ?
");

$stmt->execute([$user_id]);
$rows = $stmt->fetchAll();

/* =========================
   BUILD CART
========================= */
$cart = [];
$total = 0;

foreach ($rows as $item) {

    $stock = (int) $item['stock'];
    $requested = (int) $item['quantity'];

    // keep item even if out of stock (IMPORTANT FIX)
    $available_qty = $stock > 0 ? min($requested, $stock) : 0;

    $cart[$item['product_id']] = [
        'name' => $item['name'],
        'price' => (float) $item['price'],
        'image' => $item['image'],
        'company_name' => $item['company_name'],
        'quantity' => $available_qty,
        'requested_qty' => $requested,
        'stock' => $stock
    ];

    if ($available_qty > 0) {
        $total += $item['price'] * $available_qty;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Shopping Cart - <?= htmlspecialchars(BMW_SHOP_SITE_NAME, ENT_QUOTES, 'UTF-8') ?></title>
</head>

<body>

    <div class="cart-page">
        <div class="container">

            <h1 class="page-title">Shopping Cart</h1>

            <?php if (empty($cart)): ?>
                <div class="empty-message">
                    <p>Your cart is empty</p>
                    <p>
                        <a href="../frame/shelf.php" class="button button--primary">
                            Continue Shopping
                        </a>
                    </p>
                </div>

            <?php else: ?>
                <div class="cart-container">

                    <?php foreach ($cart as $product_id => $item): ?>

                        <div class="cart-item">

                            <div class="item-info">

                                <?php if (!empty($item['image'])): ?>
                                    <img src="../<?= htmlspecialchars($item['image']) ?>"
                                        alt="<?= htmlspecialchars($item['name']) ?>">
                                <?php else: ?>
                                    <div class="no-image">No image</div>
                                <?php endif; ?>

                                <h3><?= htmlspecialchars($item['name']) ?></h3>

                                <p class="cart-seller">
                                    by <strong><?= htmlspecialchars($item['company_name']) ?></strong>
                                </p>

                                <p>
                                    Price: <?= htmlspecialchars(BMW_SHOP_CURRENCY_SYMBOL, ENT_QUOTES, 'UTF-8') ?><?= number_format($item['price'], 2) ?>
                                    × <?= $item['quantity'] ?>
                                    =
                                    <strong>
                                        <?= htmlspecialchars(BMW_SHOP_CURRENCY_SYMBOL, ENT_QUOTES, 'UTF-8') ?><?= number_format($item['price'] * $item['quantity'], 2) ?>
                                    </strong>
                                </p>

                                <?php if ($item['stock'] <= 0): ?>
                                    <p class="cart-stock-note">Out of stock</p>
                                <?php elseif ($item['requested_qty'] > $item['quantity']): ?>
                                    <p class="cart-stock-note">
                                        Only <?= $item['quantity'] ?> available (requested <?= $item['requested_qty'] ?>)
                                    </p>
                                <?php endif; ?>

                            </div>

                            <form method="POST" class="cart-form-inline">
                                <input type="hidden" name="remove_id" value="<?= $product_id ?>">
                                <button type="submit" class="remove-btn">Remove</button>
                            </form>

                        </div>

                    <?php endforeach; ?>

                    <div class="cart-total">
                        Total: <?= htmlspecialchars(BMW_SHOP_CURRENCY_SYMBOL, ENT_QUOTES, 'UTF-8') ?><?= number_format($total, 2) ?>
                    </div>

                    <button class="checkout-btn">Proceed to Checkout</button>

                    <p style="padding:5px;">
                        <a href="../frame/shelf.php" class="button button-secondary">
                            Continue Shopping
                        </a>
                    </p>

                </div>
            <?php endif; ?>

        </div>
    </div>

</body>

</html>