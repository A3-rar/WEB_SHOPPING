<?php
require_once __DIR__ . '/../interface/auth.php';
requireSeller();
require_once __DIR__ . '/../interface/db.php';
require_once __DIR__ . '/../config.php';

$user = currentUser();

if (!$user || ($user['role'] ?? '') !== 'seller') {
    die("Access denied. Only sellers allowed.");
}

$message = '';
$editMode = false;
$editingProduct = null;

/* =========================
   IMAGE UPLOAD
========================= */
function processImageUpload($currentImage = null) {

    $file = $_FILES['image'] ?? null;

    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return $currentImage;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return $currentImage;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ext, $allowed)) {
        return $currentImage;
    }

    $uploadDir = __DIR__ . '/../icons/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = bin2hex(random_bytes(10)) . "." . $ext;

    if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
        return 'icons/' . $filename;
    }

    return $currentImage;
}

/* =========================
   HANDLE POST ACTIONS
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $task = $_POST['task'] ?? 'add';
    $id = (int)($_POST['id'] ?? 0);

    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);

    /* DELETE */
    if ($task === 'delete' && $id > 0) {

        $stmt = $pdo->prepare("
            DELETE FROM products
            WHERE id = ? AND seller_id = ?
        ");

        $stmt->execute([$id, $user['id']]);

        $message = "Product removed successfully";
    }

    /* ADD */
    if ($task === 'add') {

        $img = processImageUpload();

        $stmt = $pdo->prepare("
            INSERT INTO products (seller_id, name, description, price, stock, image)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $user['id'],
            $name,
            $desc,
            $price,
            $stock,
            $img
        ]);

        $message = "Product added successfully";
    }

    /* UPDATE */
    if ($task === 'update' && $id > 0) {

        $img = processImageUpload($_POST['current_image'] ?? null);

        $stmt = $pdo->prepare("
            UPDATE products
            SET name = ?, description = ?, price = ?, stock = ?, image = ?
            WHERE id = ? AND seller_id = ?
        ");

        $stmt->execute([
            $name,
            $desc,
            $price,
            $stock,
            $img,
            $id,
            $user['id']
        ]);

        $message = "Product updated successfully";
    }
}

/* =========================
   EDIT MODE
========================= */
if (isset($_GET['action']) && $_GET['action'] === 'edit') {

    $id = (int)$_GET['id'];

    $stmt = $pdo->prepare("
        SELECT * FROM products
        WHERE id = ? AND seller_id = ?
    ");

    $stmt->execute([$id, $user['id']]);

    $editingProduct = $stmt->fetch();

    if ($editingProduct) {
        $editMode = true;
    }
}

/* =========================
   LIST PRODUCTS
========================= */
$stmt = $pdo->prepare("
    SELECT * FROM products
    WHERE seller_id = ?
    ORDER BY id DESC
");

$stmt->execute([$user['id']]);

$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Manage Products - <?= htmlspecialchars(BMW_SHOP_SITE_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="container admin-panel">
        <header class="admin-header">
            <div>
                <h1>Admin Panel</h1>
                <p class="admin-subtitle">Add, edit, and remove products from the shop inside the admin panel only.</p>
            </div>
            <a class="button button--primary" href="../frame/shelf.php" target="contentFrame">View Store</a>
        </header>

        <?php if (!empty($message)): ?>
            <div class="admin-notice"><?= htmlspecialchars($message) ?></div>
            <script>
                (function() {
                    try {
                        var topWindow = window.top || window.parent;
                        if (topWindow && topWindow.document) {
                            var contentFrame = topWindow.document.getElementById('content-frame');
                            if (contentFrame) {
                                contentFrame.src = 'frame/shelf.php';
                            }
                        }
                    } catch (e) {}
                })();
            </script>
        <?php endif; ?>

        <div class="admin-grid">
            <section class="admin-form-card">
                <h2><?= $editMode ? 'Edit Product' : 'Add New Product' ?></h2>

                <form method="post" enctype="multipart/form-data">

                    <?php if ($editMode): ?>
                        <input type="hidden" name="task" value="update">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($editingProduct['id']) ?>">
                        <input type="hidden" name="current_image" value="<?= htmlspecialchars($editingProduct['image']) ?>">
                    <?php else: ?>
                        <input type="hidden" name="task" value="add">
                    <?php endif; ?>

                    <label>
                        Product name
                        <input type="text" name="name"
                            value="<?= $editMode ? htmlspecialchars($editingProduct['name']) : '' ?>" required>
                    </label>

                    <label>
                        Description
                        <textarea name="description" rows="4"><?= $editMode ? htmlspecialchars($editingProduct['description']) : '' ?></textarea>
                    </label>

                    <label>
                        Price
                        <input type="number" step="0.01" name="price"
                            value="<?= $editMode ? htmlspecialchars($editingProduct['price']) : '' ?>" required>
                    </label>

                    <label>
                        Stock
                        <input type="number" name="stock"
                            value="<?= $editMode ? htmlspecialchars($editingProduct['stock']) : '0' ?>" required>
                    </label>

                    <label>
                        Image (optional)
                        <input type="file" name="image" accept="image/*">
                    </label>

                    <?php if ($editMode && !empty($editingProduct['image'])): ?>
                        <p class="admin-image-note">Current image: <?= htmlspecialchars($editingProduct['image']) ?></p>
                        <img src="../<?= htmlspecialchars($editingProduct['image']) ?>"
                             style="width:100%;height:200px;object-fit:contain;border-radius:8px;margin-bottom:14px;background:#f9f9f9;padding:8px;">
                    <?php endif; ?>

                    <div class="admin-form-actions">
                        <button class="button button--primary" type="submit">
                            <?= $editMode ? 'Update Product' : 'Add Product' ?>
                        </button>

                        <?php if ($editMode): ?>
                            <a class="button button-secondary" href="add_product.php">Cancel Edit</a>
                        <?php endif; ?>
                    </div>

                </form>
            </section>

            <section>
                <h2>Product List</h2>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($products)): ?>
                            <tr>
                                <td colspan="5">No products available.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?= htmlspecialchars($product['id']) ?></td>
                                    <td><?= htmlspecialchars($product['name']) ?></td>
                                    <td><?= htmlspecialchars(BMW_SHOP_CURRENCY_SYMBOL, ENT_QUOTES, 'UTF-8') ?><?= number_format($product['price'], 2) ?></td>
                                    <td>
                                        <span class="admin-status <?= $product['stock'] > 0 ? 'in-stock' : 'out-of-stock' ?>">
                                            <?= htmlspecialchars($product['stock']) ?> in stock
                                        </span>
                                    </td>
                                    <td class="admin-actions">
                                        <a class="button button-secondary"
                                           href="add_product.php?action=edit&id=<?= htmlspecialchars($product['id']) ?>">
                                            Edit
                                        </a>

                                        <form method="post"
                                              onsubmit="return confirm('Remove this product?');"
                                              class="admin-delete-form">
                                            <input type="hidden" name="task" value="delete">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars($product['id']) ?>">
                                            <button class="button button--primary" type="submit">
                                                Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>

                </table>
            </section>
        </div>
    </div>
</body>

</html>