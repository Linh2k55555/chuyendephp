<?php
require 'guard.php';
require_once __DIR__.'/../backend/core/Database.php';
require_once __DIR__.'/../vendor/autoload.php';

$pdo = Database::getInstance();
$userId = $_SESSION['user']['id'];
$email  = $_SESSION['user']['email'];

/* Tính tổng tiền từ giỏ hàng */
$stmt = $pdo->prepare("
  SELECT SUM(price * quantity)
  FROM cart_items ci
  JOIN carts c ON ci.cart_id = c.id
  WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$total = $stmt->fetchColumn() ?? 0;

if ($_POST['payment'] === 'COD') {

  $pdo->prepare("
    INSERT INTO transactions
    (user_id, full_name, phone_number, address, ward, district, city, total, payment_method)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'COD')
  ")->execute([
    $userId,
    $_POST['full_name'],
    $_POST['phone'],
    $_POST['address'],
    $_POST['ward'],
    $_POST['district'],
    $_POST['city'],
    $total
  ]);

  $pdo->prepare("DELETE FROM carts WHERE user_id=?")->execute([$userId]);

  sendMail($email, 'Đặt hàng COD thành công', 'Đơn hàng COD đã được ghi nhận.');

  echo "<h2>🎉 Đặt hàng COD thành công</h2>";
  exit;
}


/* ================== VNPAY ================== */
require_once __DIR__.'/../backend/vnpay/create_payment.php';
