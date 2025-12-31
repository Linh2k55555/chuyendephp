<?php
require 'guard_admin.php';
require_once __DIR__ . '/../../backend/core/Database.php';

$pdo = Database::getInstance();
$products = $pdo->query("
  SELECT * FROM products
  ORDER BY id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý sản phẩm</title>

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

.actions a.add {
  background:#2ecc71;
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
  vertical-align:top;
}

tr:hover {
  background:#f9f9f9;
}

/* ===== IMAGE ===== */
.product-img {
  width:80px;
  height:80px;
  object-fit:cover;
  border-radius:6px;
  border:1px solid #ddd;
}

/* ===== PRICE ===== */
.price {
  font-weight:bold;
  color:#27ae60;
}

/* ===== BUTTON ===== */
.btn {
  padding:6px 10px;
  border-radius:5px;
  text-decoration:none;
  color:#fff;
  font-size:13px;
  display:inline-block;
}

.btn.edit {
  background:#f39c12;
}

.btn.delete {
  background:#e74c3c;
}

.btn:hover {
  opacity:.85;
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
    <h1>📦 Quản lý sản phẩm</h1>

    <div class="actions">
      <a href="dashboard.php">Dashboard</a>
      <a href="product_form.php" class="add">➕ Thêm sản phẩm</a>
      <a href="../logout.php" class="logout">Đăng xuất</a>
    </div>
  </div>

  <!-- TABLE -->
  <div class="table-wrap">
    <?php if (empty($products)): ?>
      <div class="empty">Chưa có sản phẩm nào</div>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Mô tả</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $p): ?>
          <tr>
            <td>
              <?php if (!empty($p['image'])): ?>
                <img src="<?= htmlspecialchars($p['image']) ?>" class="product-img">
              <?php else: ?>
                —
              <?php endif; ?>
            </td>

            <td><?= htmlspecialchars($p['name']) ?></td>

            <td class="price"><?= number_format($p['price']) ?> VNĐ</td>

            <td><?= nl2br(htmlspecialchars($p['description'])) ?></td>

            <td>
              <a href="product_form.php?id=<?= $p['id'] ?>" class="btn edit">✏️ Sửa</a>
              <a href="../../backend/admin/product_controller.php?action=delete&id=<?= $p['id'] ?>"
                 class="btn delete"
                 onclick="return confirm('Xóa sản phẩm này?')">🗑️ Xóa</a>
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
