<?php
require 'guard.php';
require_once __DIR__ . '/../backend/core/Database.php';

$pdo = Database::getInstance();

$stmt = $pdo->prepare("
  SELECT id, total, status, address, ward, district, city, payment_method, created_at
  FROM transactions
  WHERE user_id=?
  ORDER BY created_at DESC
");
$stmt->execute([$_SESSION['user']['id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

function statusColor($status) {
  return match ($status) {
    'Đang giao' => '#f39c12',
    'Đã giao'  => '#2ecc71',
    'Đã hủy'   => '#e74c3c',
    default    => '#3498db'
  };
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Lịch sử giao dịch</title>

<style>
* {
  box-sizing: border-box;
  font-family: "Segoe UI", Tahoma, sans-serif;
}

body {
  margin: 0;
  background: #f4f4f4;
}

/* ===== CONTAINER ===== */
.container {
  max-width: 900px;
  margin: 40px auto;
  padding: 20px;
  background: white;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  text-align: center;
}

/* ===== TITLE ===== */
h1 {
  font-size: 1.8rem;
  color: #333;
  margin-bottom: 20px;
}

/* ===== TABLE ===== */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}

th, td {
  border: 1px solid #ddd;
  padding: 12px;
  text-align: center;
}

th {
  background: #f4f4f4;
}

/* ===== STATUS BADGE ===== */
.status {
  padding: 6px 12px;
  border-radius: 5px;
  font-weight: bold;
  color: white;
  display: inline-block;
}

/* ===== BUTTON ===== */
.cancel-btn {
  background: #e74c3c;
  color: white;
  border: none;
  padding: 8px 12px;
  border-radius: 5px;
  cursor: pointer;
  transition: 0.3s;
}

.cancel-btn:hover {
  background: #c0392b;
}

.cancel-btn:disabled {
  background: #bdc3c7;
  cursor: not-allowed;
}

/* ===== MESSAGE ===== */
.message {
  font-size: 1rem;
  color: #555;
  margin-top: 20px;
}

/* ===== BACK BUTTON ===== */
.back-btn {
  display: inline-block;
  margin-top: 20px;
  padding: 10px 20px;
  background: #3498db;
  color: white;
  border-radius: 5px;
  text-decoration: none;
  font-weight: bold;
}

.back-btn:hover {
  background: #2980b9;
}
</style>
</head>

<body>

<div class="container">
  <h1>Lịch sử giao dịch</h1>

  <?php if (empty($orders)): ?>
    <p class="message">Không có lịch sử giao dịch nào.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Ngày</th>
          <th>Tổng tiền</th>
          <th>Địa chỉ</th>
          <th>Thanh toán</th>
          <th>Trạng thái</th>
          <th>Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
          <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
          <td>
            <strong><?= number_format($o['total']) ?> ₫</strong>
          </td>
          <td>
            <?= htmlspecialchars($o['address']) ?>,
            <?= htmlspecialchars($o['ward']) ?>,
            <?= htmlspecialchars($o['district']) ?>,
            <?= htmlspecialchars($o['city']) ?>
          </td>
          <td>
            <?= $o['payment_method'] === 'cod'
              ? 'Thanh toán khi nhận hàng'
              : 'Chuyển khoản' ?>
          </td>
          <td>
            <span class="status"
              style="background: <?= statusColor($o['status']) ?>">
              <?= htmlspecialchars($o['status']) ?>
            </span>
          </td>
          <td>
            <?php if (in_array($o['status'], ['Đang giao', 'Đã giao', 'Đã hủy'])): ?>
              <button class="cancel-btn" disabled>Không thể hủy</button>
            <?php else: ?>
              <button class="cancel-btn" disabled>Hủy đơn</button>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <a class="back-btn" href="home2.php">⬅ Trở về trang chủ</a>
</div>

</body>
</html>
