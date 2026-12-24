<?php
require_once __DIR__ . '/../interface/auth.php';
requireLogin();
require_once __DIR__ . '/../interface/db.php';
require_once __DIR__ . '/../config.php';

$stmt = $pdo->query("
    SELECT 
        p.id,
        p.name,
        p.description,
        p.price,
        p.stock,
        p.image,
        u.company_name
    FROM products p
    JOIN users u ON p.seller_id = u.id
    WHERE u.role = 'seller'
    ORDER BY p.created_at DESC
");

$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title><?= htmlspecialchars(BMW_SHOP_SITE_NAME, ENT_QUOTES, 'UTF-8') ?> - Product Shelf</title>
</head>

<body>

<h1 class="page-title" style="padding: 10px;">
    Products Catalog
</h1>

<?php if (empty($products)): ?>
    <p>
        No products found. Add some via the 
        <a href="../admin/add_product.php" target="contentFrame">admin page</a>.
    </p>

<?php else: ?>

    <div class="product-grid">

        <?php foreach ($products as $p): ?>
            <div class="product-card" data-product-id="<?= htmlspecialchars($p['id']) ?>">

                <?php if (!empty($p['image'])): ?>
                    <img src="../<?= htmlspecialchars($p['image']) ?>" 
                         alt="<?= htmlspecialchars($p['name']) ?>" style="width: 100%;">
                <?php else: ?>
                    <div class="no-image">No image</div>
                <?php endif; ?>

                <h3 class="product-name">
                    <?= htmlspecialchars($p['name']) ?>
                </h3>

                <p class="product-seller">
                    by <strong><?= htmlspecialchars($p['company_name']) ?></strong>
                </p>

                <p class="description">
                    <?= nl2br(htmlspecialchars($p['description'])) ?>
                </p>

                <p class="price">
                    <?= htmlspecialchars(BMW_SHOP_CURRENCY_SYMBOL, ENT_QUOTES, 'UTF-8') ?><?= number_format($p['price'], 2) ?>
                </p>

                <p class="stock <?= ($p['stock'] > 0) ? 'in-stock' : 'out-of-stock' ?>">
                    Stock: <?= (int)$p['stock'] ?>
                </p>

                <div class="product-actions">

                    <?php if ((int)$p['stock'] > 0): ?>
                        <form action="../interface/add_to_cart.php" method="POST">
                            <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                            <button class="button button--primary" type="submit">
                                Add to Cart
                            </button>
                        </form>
                    <?php else: ?>
                        <button class="button button--primary" type="button" disabled>
                            Out of Stock
                        </button>
                    <?php endif; ?>

                </div>

            </div>
        <?php endforeach; ?>

    </div>

<?php endif; ?>

<footer>
    © <?= date('Y') ?> <?= htmlspecialchars(BMW_SHOP_BRAND_NAME, ENT_QUOTES, 'UTF-8') ?>.
    <?= htmlspecialchars(BMW_SHOP_TAGLINE, ENT_QUOTES, 'UTF-8') ?>
</footer>

</body>
</html>