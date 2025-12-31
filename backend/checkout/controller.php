<?php
session_start();
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    exit('LOGIN_REQUIRED');
}

$pdo = Database::getInstance();
$userId = $_SESSION['user']['id'];
$data = $_POST;

$method = $data['payment_method'] ?? '';

/* ===== TÍNH TỔNG TIỀN GIỎ HÀNG ===== */
$stmt = $pdo->prepare("
  SELECT SUM(ci.price * ci.quantity)
  FROM cart_items ci
  JOIN carts c ON ci.cart_id = c.id
  WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$total = $stmt->fetchColumn();

if ($total <= 0) {
    exit('Giỏ hàng trống');
}

/* ===== TẠO ĐƠN HÀNG ===== */
$stmt = $pdo->prepare("
  INSERT INTO transactions
  (user_id, full_name, phone_number, address, ward, district, city, total, payment_method)
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->execute([
    $userId,
    $data['full_name'],
    $data['phone'],
    $data['address'],
    $data['ward'],
    $data['district'],
    $data['city'],
    $total,
    $method
]);

$orderId = $pdo->lastInsertId();

/* ===== XÓA GIỎ HÀNG ===== */
$pdo->prepare("
  DELETE ci FROM cart_items ci
  JOIN carts c ON ci.cart_id = c.id
  WHERE c.user_id = ?
")->execute([$userId]);

/* ===== GỬI EMAIL ===== */
$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'nguoila21121982@gmail.com';
$mail->Password = 'ayfx rvmb kcjj aoes';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('YOUR_EMAIL@gmail.com', 'SHOP DEMO');
$mail->addAddress($_SESSION['user']['email']);
$mail->Subject = 'Xác nhận đơn hàng #' . $orderId;

$mail->Body = "
Đơn hàng của bạn đã được tạo thành công.
Mã đơn: #{$orderId}
Tổng tiền: " . number_format($total) . " VNĐ
Phương thức: {$method}
";

$mail->send();

echo 'SUCCESS';
