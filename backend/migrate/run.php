<?php
require __DIR__ . '/create_database.php';

$config = require __DIR__ . '/../config/database.php';

$pdo = new PDO(
    "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}",
    $config['user'],
    $config['pass'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

require __DIR__ . '/users.table.php';
require __DIR__ . '/products.table.php';
require __DIR__ . '/carts.table.php';
require __DIR__ . '/cart_items.table.php';
require __DIR__ . '/transactions.table.php';
require __DIR__ . '/login_logs.table.php';

echo "🎉 MIGRATE TOÀN BỘ DATABASE THÀNH CÔNG\n";
