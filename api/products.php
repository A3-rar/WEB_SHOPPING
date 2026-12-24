<?php
require_once __DIR__ . '/../interface/db.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $stmt = $pdo->query('SELECT id, name, description, price, stock, image FROM products ORDER BY created_at DESC');
    $products = $stmt->fetchAll();
    echo json_encode(['status' => 'ok', 'data' => $products], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    error_log('Product API query failed: ' . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Unable to load products.']);
}
