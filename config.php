<?php
// Change these for your shop. Environment variables take precedence.
define('BMW_SHOP_SITE_NAME', getenv('BMW_SHOP_SITE_NAME') ?: 'BMW Shop');
define('BMW_SHOP_BRAND_NAME', getenv('BMW_SHOP_BRAND_NAME') ?: 'BHAT MOTOR WORKS');
define('BMW_SHOP_TAGLINE', getenv('BMW_SHOP_TAGLINE') ?: 'Best Quality Car Accessories at Unbeatable Prices.');
define('BMW_SHOP_CURRENCY_SYMBOL', getenv('BMW_SHOP_CURRENCY_SYMBOL') ?: '₹');

define('BMW_SHOP_DB_HOST', getenv('BMW_SHOP_DB_HOST') ?: '127.0.0.1');
define('BMW_SHOP_DB_PORT', getenv('BMW_SHOP_DB_PORT') ?: '3306');
define('BMW_SHOP_DB_NAME', getenv('BMW_SHOP_DB_NAME') ?: 'bmw_shop');
define('BMW_SHOP_DB_USER', getenv('BMW_SHOP_DB_USER') ?: 'root');
$dbPassword = getenv('BMW_SHOP_DB_PASS');
define('BMW_SHOP_DB_PASS', $dbPassword === false ? '' : $dbPassword);
unset($dbPassword);
