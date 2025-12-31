<?php
require 'guard_admin.php';
require_once __DIR__ . '/../../backend/core/Database.php';

$pdo = Database::getInstance();
$orders = $pdo->query("
  SELECT *
  FROM transactions
  ORDER BY id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý đơn hàng</title>

<style>
body {
  margin:0;
  font-family: Arial, sans-serif;
  background:#f4f4f4;
}

/* ===== CONTAINER ===== */
.container {
  padding:20px;
}

/* ===== HEADER ===== */
.header {
  display:flex;
  justify-content:space-between;
  align-items:center;
  background:#2c3e50;
  color:#fff;
  padding:15px 20px;
  border-radius:10px;
}

.header h1 {
  margin:0;
}

.actions {
  display:flex;
  gap:12px;
}

.actions a {
  background:#3498db;
  color:#fff;
  padding:8px 14px;
  border-radius:5px;
  text-decoration:none;
  font-size:14px;
}

.actions a.logout {
  background:#e74c3c;
}

.actions a:hover {
  opacity:.85;
}

/* ===== TABLE ===== */
.table-wrap {
  margin-top:20px;
  background:#fff;
  border-radius:10px;
  overflow:hidden;
}

table {
  width:100%;
  border-collapse:collapse;
}

th {
  background:#3498db;
  color:#fff;
  padding:12px;
  text-align:left;
}

td {
  padding:12px;
  border-bottom:1px solid #ddd;
}

tr:hover {
  background:#f9f9f9;
}

/* ===== STATUS ===== */
select {
  padding:6px 8px;
  border-radius:5px;
  border:1px solid #ccc;
}

/* ===== BUTTON ===== */
button {
  margin-left:8px;
  padding:6px 10px;
  border:none;
  border-radius:5px;
  background:#2ecc71;
  color:#fff;
  cursor:pointer;
}

button:hover {
  background:#27ae60;
}

/* ===== EMPTY ===== */
.empty {
  text-align:center;
  padding:30px;
  color:#777;
}
</style>
</head>

<body>

<div class="container">

  <!-- HEADER -->
  <div class="header">
    <h1>🧾 Quản lý đơn hàng</h1>

    <div class="actions">
      <a href="dashboard.php">Dashboard</a>
      <a href="products.php">Sản phẩm</a>
      <a href="../logout.php" class="logout">Đăng xuất</a>
    </div>
  </div>

  <!-- TABLE -->
  <div class="table-wrap">
    <?php if (empty($orders)): ?>
      <div class="empty">Không có đơn hàng nào</div>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Ngày đặt</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Cập nhật</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $o): ?>
          <tr>
            <td>#<?= $o['id'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
            <td><?= number_format($o['total']) ?> VNĐ</td>
            <td><?= htmlspecialchars($o['status']) ?></td>
            <td>
              <?php if (!in_array($o['status'], ['Đã huỷ','Đã giao'])): ?>
              <form method="post" action="../../backend/admin/order_controller.php" style="display:flex;align-items:center;">
                <input type="hidden" name="id" value="<?= $o['id'] ?>">

                <select name="status">
                  <?php if ($o['status'] === 'Chờ xác nhận'): ?>
                    <option>Đã xác nhận</option>
                  <?php elseif ($o['status'] === 'Đã xác nhận'): ?>
                    <option>Đang giao</option>
                  <?php elseif ($o['status'] === 'Đang giao'): ?>
                    <option>Đã giao</option>
                  <?php endif; ?>
                </select>

                <button>Cập nhật</button>
              </form>
              <?php else: ?>
                —
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

</div>

</body>
</html>
