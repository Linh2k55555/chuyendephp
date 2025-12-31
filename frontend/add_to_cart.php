<?php
require 'guard.php';
require_once __DIR__ . '/../backend/core/Database.php';

$pdo = Database::getInstance();

$userId = $_SESSION['user']['id'];

$productId = $_POST['product_id'] ?? null;
$price     = $_POST['price'] ?? null;

if (!$productId || !$price) {
  die("Thiếu dữ liệu");
}

/* ================== LẤY / TẠO CART ================== */
$stmt = $pdo->prepare("SELECT id FROM carts WHERE user_id = ?");
$stmt->execute([$userId]);
$cart = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cart) {
  // tạo cart mới
  $stmt = $pdo->prepare("INSERT INTO carts (user_id) VALUES (?)");
  $stmt->execute([$userId]);
  $cartId = $pdo->lastInsertId();
} else {
  $cartId = $cart['id'];
}

/* ================== KIỂM TRA SP ĐÃ CÓ TRONG CART ================== */
$stmt = $pdo->prepare("
  SELECT id, quantity
  FROM cart_items
  WHERE cart_id = ? AND product_id = ?
");
$stmt->execute([$cartId, $productId]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if ($item) {
  // đã có → tăng số lượng
  $stmt = $pdo->prepare("
    UPDATE cart_items
    SET quantity = quantity + 1
    WHERE id = ?
  ");
  $stmt->execute([$item['id']]);
} else {
  // chưa có → thêm mới
  $stmt = $pdo->prepare("
    INSERT INTO cart_items (cart_id, product_id, price, quantity)
    VALUES (?, ?, ?, 1)
  ");
  $stmt->execute([$cartId, $productId, $price]);
}

/* ================== QUAY LẠI TRANG ================== */
header("Location: home2.php");
exit;
