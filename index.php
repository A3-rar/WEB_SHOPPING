<?php
require_once __DIR__ . '/interface/auth.php';
require_once __DIR__ . '/config.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(BMW_SHOP_SITE_NAME, ENT_QUOTES, 'UTF-8') ?> - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-app">
    <iframe id="header-frame" name="headerFrame" src="frame/header.php" title="Header"></iframe>
    <iframe id="content-frame" name="contentFrame" src="frame/shelf.php" title="Product shelf"></iframe>
</body>
</html>
