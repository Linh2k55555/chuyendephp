<?php
require 'guard.php';
require_once __DIR__ . '/../backend/core/Database.php';

$pdo = Database::getInstance();

$pdo->prepare("
    UPDATE cart_items
    SET quantity=?
    WHERE id=?
")->execute([
    max(1, (int)$_POST['quantity']),
    $_POST['id']
]);

header("Location: home2.php");
exit;
