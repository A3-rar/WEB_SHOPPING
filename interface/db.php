<?php
require_once __DIR__ . '/../config.php';

try {
    $pdo = new PDO(
        'mysql:host=' . BMW_SHOP_DB_HOST . ';port=' . BMW_SHOP_DB_PORT . ';dbname=' . BMW_SHOP_DB_NAME . ';charset=utf8mb4',
        BMW_SHOP_DB_USER,
        BMW_SHOP_DB_PASS,
        [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    error_log('Database connection failed: ' . $e->getMessage());
    echo 'Database connection failed. Check your database configuration.';
    exit;
}