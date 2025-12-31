<?php
require 'guard_admin.php';
require_once __DIR__ . '/../../backend/core/Database.php';


$pdo = Database::getInstance();

/* LẤY SẢN PHẨM */
$stmt = $pdo->query("SELECT name, price, description, image FROM products ORDER BY id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>
/* ===== RESET ===== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: Arial, sans-serif;
}

body {
  background: #f4f6f8;
}

/* ===== CONTAINER ===== */
.container {
  max-width: 1200px;
  margin: 30px auto;
  padding: 20px;
}

/* ===== HEADER ===== */
.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #3498db;
  padding: 15px 20px;
  border-radius: 8px;
  color: #fff;
}

.header h1 {
  font-size: 1.8rem;
}

/* ===== BUTTONS ===== */
.actions {
  display: flex;
  gap: 12px;
}

.actions a {
  padding: 8px 15px;
  border-radius: 5px;
  color: #fff;
  text-decoration: none;
  font-size: 0.95rem;
  transition: 0.3s;
}

.actions a.logout {
  background: #e74c3c;
}

.actions a.primary {
  background: #2ecc71;
}

.actions a.info {
  background: #1abc9c;
}

.actions a:hover {
  opacity: 0.85;
}

/* ===== TITLE ===== */
.section-title {
  margin: 30px 0 15px;
  font-size: 1.5rem;
}

/* ===== PRODUCT GRID ===== */
.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
}

/* ===== PRODUCT CARD ===== */
.product-card {
  background: #fff;
  border-radius: 10px;
  padding: 15px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  text-align: center;
}

.product-card img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  border-radius: 8px;
  margin-bottom: 10px;
}

.product-card h3 {
  font-size: 1.2rem;
  margin-bottom: 5px;
}

.product-card p {
  font-size: 0.9rem;
  color: #555;
  margin-bottom: 5px;
}

.price {
  font-weight: bold;
  color: #27ae60;
}

/* ===== MESSAGE ===== */
.message {
  text-align: center;
  font-size: 1.1rem;
  margin-top: 20px;
  color: #e74c3c;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
  .header {
    flex-direction: column;
    gap: 10px;
  }
}
</style>
</head>

<body>

<div class="container">

  <!-- ===== HEADER ===== -->
  <div class="header">
    <h1>Quản lý sản phẩm</h1>
    <div class="actions">
      <a href="../logout.php" class="logout">Đăng xuất</a>
      <a href="products.php" class="primary">Quản lý sản phẩm</a>
      <a href="orders.php" class="info">Quản lý đơn hàng</a>
    </div>
  </div>

  <!-- ===== CONTENT ===== -->
  <h2 class="section-title">Danh sách sản phẩm</h2>

  <?php if (empty($products)): ?>
    <p class="message">Không có sản phẩm nào được tìm thấy.</p>
  <?php else: ?>
    <div class="product-grid">
      <?php foreach ($products as $p): ?>
        <div class="product-card">
          <?php if (!empty($p['image'])): ?>
            <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
          <?php else: ?>
            <p>Không có hình ảnh</p>
          <?php endif; ?>

          <h3><?= htmlspecialchars($p['name']) ?></h3>

          <p class="price">
            <?= number_format($p['price'], 0, ',', '.') ?> VNĐ
          </p>

          <p><?= htmlspecialchars($p['description']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>

</body>
</html>
