<?php
require 'guard_admin.php';
require_once __DIR__ . '/../../backend/core/Database.php';

$pdo = Database::getInstance();

$id = $_GET['id'] ?? null;
$product = [
  'name' => '',
  'price' => '',
  'description' => '',
  'image' => ''
];

if ($id) {
  $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
  $stmt->execute([$id]);
  $product = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$product) {
    die('Sản phẩm không tồn tại');
  }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title><?= $id ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></title>

<style>
body {
  margin:0;
  font-family: Arial, sans-serif;
  background:#f4f4f4;
}

/* ===== CONTAINER ===== */
.container {
  max-width:600px;
  margin:30px auto;
}

/* ===== HEADER ===== */
.header {
  background:#2c3e50;
  color:#fff;
  padding:15px 20px;
  border-radius:10px;
  margin-bottom:20px;
}

.header h1 {
  margin:0;
}

/* ===== FORM ===== */
.form-box {
  background:#fff;
  padding:25px;
  border-radius:10px;
  box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

label {
  font-weight:bold;
  margin-top:10px;
  display:block;
}

input, textarea {
  width:100%;
  padding:10px;
  margin-top:6px;
  border:1px solid #ccc;
  border-radius:5px;
  font-size:14px;
}

textarea {
  resize:vertical;
  min-height:100px;
}

/* ===== IMAGE ===== */
.preview {
  margin-top:10px;
}

.preview img {
  max-width:150px;
  border-radius:6px;
  border:1px solid #ddd;
}

/* ===== BUTTON ===== */
button {
  width:100%;
  padding:12px;
  margin-top:20px;
  background:#3498db;
  color:#fff;
  border:none;
  border-radius:6px;
  font-size:16px;
  cursor:pointer;
}

button:hover {
  background:#2980b9;
}

/* ===== FOOTER LINK ===== */
.back {
  text-align:center;
  margin-top:15px;
}

.back a {
  text-decoration:none;
  color:#3498db;
}

.back a:hover {
  text-decoration:underline;
}
</style>
</head>

<body>

<div class="container">

  <!-- HEADER -->
  <div class="header">
    <h1><?= $id ? '✏️ Sửa sản phẩm' : '➕ Thêm sản phẩm' ?></h1>
  </div>

  <!-- FORM -->
  <div class="form-box">
    <form
      method="post"
      enctype="multipart/form-data"
      action="../../backend/admin/product_controller.php?action=<?= $id ? 'update' : 'add' ?>"
    >
      <?php if ($id): ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="old_image" value="<?= htmlspecialchars($product['image']) ?>">
      <?php endif; ?>

      <label>Tên sản phẩm</label>
      <input
        name="name"
        required
        value="<?= htmlspecialchars($product['name']) ?>"
        placeholder="Nhập tên sản phẩm"
      >

      <label>Giá (VNĐ)</label>
      <input
        type="number"
        name="price"
        required
        value="<?= htmlspecialchars($product['price']) ?>"
        placeholder="Nhập giá sản phẩm"
      >

      <label>Mô tả</label>
      <textarea
        name="description"
        placeholder="Mô tả chi tiết sản phẩm"
      ><?= htmlspecialchars($product['description']) ?></textarea>

      <label>Ảnh sản phẩm</label>

      <?php if (!empty($product['image'])): ?>
        <div class="preview">
          <img src="<?= htmlspecialchars($product['image']) ?>">
        </div>
      <?php endif; ?>

      <input type="file" name="image" accept="image/*">

      <button>
        <?= $id ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm' ?>
      </button>
    </form>
  </div>

  <div class="back">
    <a href="products.php">⬅ Quay lại danh sách sản phẩm</a>
  </div>

</div>

</body>
</html>
