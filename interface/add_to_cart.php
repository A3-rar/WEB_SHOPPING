<?php
require_once __DIR__ . '/auth.php';
requireLogin();
require_once __DIR__ . '/db.php';

$user = currentUser();
$user_id = $user['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $product_id = (int)($_POST['product_id'] ?? 0);

    if ($product_id <= 0) {
        die("Invalid product.");
    }

    // fetch product stock
    $stmt = $pdo->prepare("
        SELECT id, stock 
        FROM products 
        WHERE id = ?
    ");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if (!$product) {
        die("Product not found.");
    }

    $stock = (int)$product['stock'];

    // check existing cart item
    $stmt = $pdo->prepare("
        SELECT quantity 
        FROM cart 
        WHERE user_id = ? AND product_id = ?
    ");
    $stmt->execute([$user_id, $product_id]);
    $existing_qty = $stmt->fetchColumn();

    $existing_qty = $existing_qty ? (int)$existing_qty : 0;
    $new_qty = $existing_qty + 1;

    // stock check
    if ($new_qty > $stock) {
        echo "<script>
            alert('Cannot add more than available stock');
            window.history.back();
        </script>";
        exit;
    }

    if ($existing_qty > 0) {
        // update quantity
        $stmt = $pdo->prepare("
            UPDATE cart 
            SET quantity = ? 
            WHERE user_id = ? AND product_id = ?
        ");
        $stmt->execute([$new_qty, $user_id, $product_id]);

    } else {
        // insert new item
        $stmt = $pdo->prepare("
            INSERT INTO cart (user_id, product_id, quantity)
            VALUES (?, ?, 1)
        ");
        $stmt->execute([$user_id, $product_id]);
    }
}

// reload UI + redirect back
echo "<script>
    try {
        if (window.parent && window.parent.document) {
            const hf = window.parent.document.getElementById('header-frame');
            if (hf && hf.contentWindow) {
                hf.contentWindow.location.reload();
            }
        }
    } catch(e) {}

    window.location.href = '../frame/shelf.php';
</script>";
exit;