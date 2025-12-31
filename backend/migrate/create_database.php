<?php

$config = require __DIR__ . '/../config/database.php';

$pdo = new PDO(
    "mysql:host={$config['host']};charset={$config['charset']}",
    $config['user'],
    $config['pass'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$pdo->exec("
    CREATE DATABASE IF NOT EXISTS `{$config['dbname']}`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci
");

echo "✅ Database {$config['dbname']} ready\n";
