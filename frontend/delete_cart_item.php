<?php
require 'guard.php';
require_once __DIR__ . '/../backend/core/Database.php';

$pdo = Database::getInstance();
$userId = $_SESSION['user']['id'];

$cartItemId = $_POST['cart_item_id'] ?? null;

if (!$cartItemId) {
  die("Thiếu cart_item_id");
}

/* ===== KIỂM TRA CART ITEM CÓ THUỘC USER KHÔNG ===== */
$stmt = $pdo->prepare("
  SELECT ci.id
  FROM cart_items ci
  JOIN carts c ON ci.cart_id = c.id
  WHERE ci.id = ? AND c.user_id = ?
");
$stmt->execute([$cartItemId, $userId]);

$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
  die("Không có quyền xóa");
}

/* ===== XÓA ===== */
$stmt = $pdo->prepare("DELETE FROM cart_items WHERE id = ?");
$stmt->execute([$cartItemId]);

header("Location: home2.php");
exit;
