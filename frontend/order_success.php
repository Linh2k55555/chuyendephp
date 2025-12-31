<?php
require 'guard.php';

$orderId = $_GET['id'] ?? null;
if (!$orderId) {
    header("Location: home2.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đặt hàng thành công</title>
<style>
body {
  font-family: Arial;
  background:#f4f4f4;
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}
.box {
  background:#fff;
  padding:30px;
  text-align:center;
  width:400px;
  border-radius:8px;
}
a {
  display:inline-block;
  margin-top:15px;
  text-decoration:none;
  color:#fff;
  background:#28a745;
  padding:10px 15px;
}
</style>
</head>

<body>

<div class="box">
  <h2>🎉 Đặt hàng thành công</h2>
  <p>Mã đơn hàng: <b>#<?= htmlspecialchars($orderId) ?></b></p>
  <p>Cảm ơn bạn đã mua sắm!</p>

  <a href="home2.php">🏠 Về trang chủ</a><br><br>
  <a href="orders.php">📜 Xem lịch sử đơn hàng</a>
</div>

</body>
</html>
