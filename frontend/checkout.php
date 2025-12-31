<?php
require 'guard.php';
require_once __DIR__ . '/../backend/core/Database.php';
require_once __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$pdo = Database::getInstance();
$userId = $_SESSION['user']['id'];

/* ================= LOAD ĐỊA CHỈ XLSX ================= */
$spreadsheet = IOFactory::load(__DIR__ . '/../diachi.xlsx');
$rows = $spreadsheet->getActiveSheet()->toArray();

$locations = [];
foreach ($rows as $i => $row) {
  if ($i === 0) continue;

  $ward     = trim($row[1] ?? '');
  $district = trim($row[5] ?? '');
  $city     = trim($row[7] ?? '');

  if (!$ward || !$district || !$city) continue;
  $locations[$city][$district][] = $ward;
}

/* ================= LẤY GIỎ HÀNG ================= */
$stmt = $pdo->prepare("
  SELECT ci.id AS cart_item_id, p.name, p.image, ci.price, ci.quantity
  FROM cart_items ci
  JOIN carts c ON ci.cart_id = c.id
  JOIN products p ON ci.product_id = p.id
  WHERE c.user_id=?
");
$stmt->execute([$userId]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ================= TÍNH TIỀN ================= */
$total = 0;
foreach ($items as $i) {
  $total += $i['price'] * $i['quantity'];
}

$shippingFee = 50000;
$grandTotal  = $total + $shippingFee;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thanh toán</title>

<style>
body {
  margin:0;
  background:#f4f4f4;
  font-family: Arial, sans-serif;
}
.checkout-wrap {
  max-width:1200px;
  margin:40px auto;
  display:grid;
  grid-template-columns: 2fr 1fr;
  gap:30px;
}
.box {
  background:#fff;
  padding:25px;
  border-radius:10px;
  box-shadow:0 4px 10px rgba(0,0,0,.1);
}
h2 { margin-top:0 }

/* FORM */
label { font-weight:bold }
input, select, button {
  width:100%;
  padding:10px;
  margin:6px 0 14px;
}
button {
  background:#28a745;
  border:none;
  color:#fff;
  font-size:16px;
  cursor:pointer;
}
button:hover { background:#218838 }

/* CART */
.cart-item {
  display:flex;
  gap:12px;
  border-bottom:1px solid #eee;
  padding:10px 0;
}
.cart-item img {
  width:60px;
  height:60px;
  object-fit:cover;
  border-radius:6px;
  border:1px solid #ddd;
}
.cart-info { flex:1 }
.remove-btn {
  background:none;
  border:none;
  color:red;
  cursor:pointer;
}

/* TOTAL */
.total {
  font-size:15px;
  line-height:1.8;
}
.total strong {
  font-size:18px;
}
</style>
</head>

<body>

<div class="checkout-wrap">

<!-- ================= LEFT: FORM ================= -->
<div class="box">
<h2>Thông tin giao hàng</h2>

<form method="post" action="../backend/checkout/create_order.php">

<label>Họ và tên</label>
<input name="full_name" required>

<label>Số điện thoại</label>
<input name="phone" required>

<label>Địa chỉ chi tiết</label>
<input name="address" required>

<label>Tỉnh / Thành phố</label>
<select id="city" name="city" required>
  <option value="">Chọn Tỉnh / Thành phố</option>
  <?php foreach ($locations as $city => $d): ?>
    <option value="<?= htmlspecialchars($city) ?>"><?= htmlspecialchars($city) ?></option>
  <?php endforeach; ?>
</select>

<label>Quận / Huyện</label>
<select id="district" name="district" required>
  <option value="">Chọn Quận / Huyện</option>
</select>

<label>Phường / Xã</label>
<select id="ward" name="ward" required>
  <option value="">Chọn Phường / Xã</option>
</select>

<label>Hình thức thanh toán</label>
<label><input type="radio" name="payment_method" value="COD" checked> COD</label>
<label><input type="radio" name="payment_method" value="TRANSFER"> Chuyển khoản</label>

<!-- ===== CHỐNG SỬA GIÁ ===== -->
<input type="hidden" name="shipping_fee" value="<?= $shippingFee ?>">
<input type="hidden" name="client_total" value="<?= $grandTotal ?>">

<button type="submit">Thanh toán</button>
</form>
</div>

<!-- ================= RIGHT: CART ================= -->
<div class="box">
<h2>🛒 Giỏ hàng</h2>

<?php if (empty($items)): ?>
<p>Giỏ hàng trống</p>
<?php endif; ?>

<?php foreach ($items as $p): ?>
<div class="cart-item">
  <img src="<?= htmlspecialchars($p['image']) ?>">
  <div class="cart-info">
    <b><?= htmlspecialchars($p['name']) ?></b><br>
    <?= number_format($p['price']) ?> VNĐ × <?= $p['quantity'] ?>
  </div>
  <button class="remove-btn" data-id="<?= $p['cart_item_id'] ?>">❌</button>
</div>
<?php endforeach; ?>

<hr>

<div class="total">
  Tạm tính: <?= number_format($total) ?> VNĐ<br>
  Phí ship: <?= number_format($shippingFee) ?> VNĐ<br>
  <strong>Tổng cộng: <?= number_format($grandTotal) ?> VNĐ</strong>
</div>
</div>

</div>

<script>
const locations = <?= json_encode($locations, JSON_UNESCAPED_UNICODE) ?>;
const city = document.getElementById('city');
const district = document.getElementById('district');
const ward = document.getElementById('ward');

city.onchange = () => {
  district.innerHTML = '<option value="">Chọn Quận / Huyện</option>';
  ward.innerHTML = '<option value="">Chọn Phường / Xã</option>';
  if (!locations[city.value]) return;
  Object.keys(locations[city.value]).forEach(d => {
    district.innerHTML += `<option value="${d}">${d}</option>`;
  });
};

district.onchange = () => {
  ward.innerHTML = '<option value="">Chọn Phường / Xã</option>';
  const list = locations[city.value]?.[district.value] || [];
  list.forEach(w => {
    ward.innerHTML += `<option value="${w}">${w}</option>`;
  });
};

// xóa sản phẩm
document.querySelectorAll('.remove-btn').forEach(btn => {
  btn.onclick = () => {
    if (!confirm('Xóa sản phẩm này?')) return;
    fetch('/php-shop/backend/cart/delete.php', {
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body:JSON.stringify({id:btn.dataset.id})
    }).then(() => location.reload());
  };
});
</script>

</body>
</html>
