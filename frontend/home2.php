<?php
require 'guard.php';
require_once __DIR__ . '/../backend/core/Database.php';

$pdo = Database::getInstance();
$userId = $_SESSION['user']['id'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Coffee House</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

<style>
/* ================= RESET ================= */
* { margin:0; padding:0; box-sizing:border-box; font-family: "Playfair Display", serif; }
body { background:#f7f7f7; }

/* ================= NAVBAR ================= */
.navbar {
  position: fixed;
  top: 0; left: 0;
  width: 100%;
  padding: 15px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: rgba(20,12,8,0.4);
  backdrop-filter: blur(8px);
  z-index: 1000;
}
.logo { color:#fff; font-size:24px; font-weight:600; }
.nav-right {
  display: flex;
  align-items: center;
  gap: 18px; /* khoảng cách giữa 🛒 và 👤 */
}

.icon-btn {
  background: none;
  border: none;
  font-size: 22px;
  color: #fff;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Đảm bảo dropdown không phá layout ngang */
.dropdown {
  position: relative;
  display: flex;
  align-items: center;
}

/* ================= DROPDOWN ================= */
.dropdown { position:relative; }
.dropdown-menu {
  position:absolute; top:40px; right:0;
  background:#fff; border-radius:8px;
  box-shadow:0 5px 15px rgba(0,0,0,.15);
  min-width:180px; display:none;
}
.dropdown.open .dropdown-menu { display:block; }
.dropdown-menu a, .dropdown-menu form button {
  display:block; padding:12px 15px;
  text-decoration:none; color:#333;
  border:none; background:none; width:100%;
  text-align:left; cursor:pointer;
}
.dropdown-menu a:hover, .dropdown-menu button:hover {
  background:#f5f5f5;
}

/* ================= CAROUSEL ================= */
.carousel {
  margin-top:70px;
  position:relative;
  width:100%;
  height:500px;
  overflow:hidden;
}
.carousel-inner {
  display:flex;
  transition: transform .5s ease-in-out;
  height:100%;
}
.carousel-item {
  min-width:100%;
  position:relative;
}
.carousel-item img {
  width:100%; height:100%; object-fit:cover;
}
.carousel-overlay {
  position:absolute;
  inset:0;
  background:rgba(0,0,0,.5);
  display:flex;
  flex-direction:column;
  justify-content:center;
  align-items:center;
  color:#fff;
  text-align:center;
}
.carousel-overlay h2 { font-size:36px; margin-bottom:10px; }
.carousel-overlay p { font-size:18px; margin-bottom:20px; }
.carousel-overlay a {
  padding:10px 20px;
  background:#e74c3c;
  color:#fff;
  border-radius:5px;
  text-decoration:none;
}
.carousel button {
  position:absolute;
  top:50%;
  transform:translateY(-50%);
  background:rgba(0,0,0,.5);
  border:none;
  color:#fff;
  font-size:28px;
  padding:10px;
  cursor:pointer;
  border-radius:50%;
}
.carousel .prev { left:10px; }
.carousel .next { right:10px; }

/* ================= PRODUCTS ================= */
.products {
  padding:50px 40px;
  text-align:center;
}
.products h2 {
  font-size:2.5rem;
  margin-bottom:30px;
}
.grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 25px;
  max-width: 1300px;
  margin: 0 auto;
}

.card {
  background:#fff;
  padding:20px;
  border-radius:12px;
  box-shadow:0 4px 10px rgba(0,0,0,.1);
  transition:.3s;
}
.card:hover {
  transform:translateY(-5px);
  box-shadow:0 10px 20px rgba(0,0,0,.2);
}
.card img {
  width:100%;
  height:200px;
  object-fit:cover;
  border-radius:8px;
  margin-bottom:15px;
}
.card h3 { font-size:1.3rem; }
.card p { font-size:.9rem; color:#666; }
.card .price {
  font-size:1.1rem;
  color:#ff5733;
  font-weight:bold;
 //

  margin:10px 0;
}
.card button {
  width:100%;
  padding:12px;
  border:none;
  border-radius:8px;
  background:linear-gradient(45deg,#ff416c,#ff4b2b);
  color:#fff;
  font-size:1rem;
  cursor:pointer;
}
.card button:hover {
  transform:scale(1.05);
}
.cart-sidebar {
  position: fixed;
  top: 0;
  right: -380px; /* ẨN */
  width: 360px;
  height: 100%;
  background: #fff;
  box-shadow: -4px 0 12px rgba(0,0,0,0.2);
  z-index: 2000;
  padding: 20px;
  transition: right 0.35s ease;
  display: flex;
  flex-direction: column;
}

.cart-sidebar.open {
  right: 0; /* HIỆN */
}

.cart-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #ddd;
  padding-bottom: 10px;
}

.cart-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 0;
  border-bottom: 1px solid #ddd;
}

.remove-btn {
  background: none;
  border: none;
  font-size: 18px;
  cursor: pointer;
}

.remove-btn:hover {
  color: red;
}


.checkout-btn {
  margin-top: 15px;
  padding: 12px;
  background: #27ae60;
  border: none;
  color: #fff;
  font-size: 16px;
  border-radius: 6px;
  cursor: pointer;
}
/* ================= FOOTER ================= */
footer {
  background: linear-gradient(180deg, #1b1b1b 0%, #121212 100%);
  color: #d0d0d0;
  padding: 60px 60px 25px;
}

/* ÉP FONT ĐỒNG BỘ */
footer,
footer * {
  font-family: "Playfair Display", serif !important;
}

/* FOOTER GRID */
.footer-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 40px;
  max-width: 1200px;
  margin: auto;
}

/* FOOTER TITLE */
footer h4 {
  color: #f39c12;
  font-size: 16px;
  font-weight: 600;
  margin-bottom: 18px;
  letter-spacing: 0.4px;
}

/* FOOTER TEXT */
footer p,
footer a {
  font-size: 13px;
  line-height: 1.7;
  color: #bfbfbf;
  text-decoration: none;
  margin-bottom: 10px;
  display: block;
}

footer a:hover {
  color: #ffffff;
}

/* CONTACT ICON */
footer p i {
  margin-right: 6px;
  color: #d8922b;
}

/* SOCIAL */
.social {
  display: flex;
  gap: 14px;
  margin-top: 10px;
}

.social a {
  font-size: 18px;
  color: #bfbfbf;
  transition: all 0.3s ease;
}

.social a:hover {
  color: #d8922b;
  transform: translateY(-2px);
}

/* COPYRIGHT */
.copy {
  margin-top: 45px;
  padding-top: 15px;
  border-top: 1px solid rgba(255,255,255,0.08);
  text-align: center;
  font-size: 12px;
  color: #8c8c8c;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 1200px) {
  .grid {
    grid-template-columns: repeat(4, 1fr);
  }
}

@media (max-width: 992px) {
  .grid {
    grid-template-columns: repeat(3, 1fr);
  }

  .footer-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 768px) {
  .products {
    padding: 100px 20px 60px;
  }

  .grid {
    grid-template-columns: repeat(2, 1fr);
  }

  footer {
    padding: 50px 20px 25px;
  }
}

@media (max-width: 480px) {
  .grid {
    grid-template-columns: 1fr;
  }
}

</style>
</head>

<body>
<!-- ===== CART SIDEBAR ===== -->
<div class="cart-sidebar" id="cartSidebar">
  <div class="cart-header">
    <h3>Giỏ hàng</h3>
    <button onclick="toggleCart()">❌</button>
  </div>

  <div class="cart-items">
<?php
$stmt = $pdo->prepare("
  SELECT ci.id AS cart_item_id, p.name, ci.price, ci.quantity
  FROM cart_items ci
  JOIN carts c ON ci.cart_id = c.id
  JOIN products p ON ci.product_id = p.id
  WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;

if (empty($items)):
?>
  <p>Giỏ hàng đang trống</p>
<?php else:
  foreach ($items as $i):
    $total += $i['price'] * $i['quantity'];
?>
  <div class="cart-item">
    <div>
      <b><?= htmlspecialchars($i['name']) ?></b><br>
      <?= number_format($i['price']) ?> VNĐ × <?= $i['quantity'] ?>
    </div>

    <form method="post" action="delete_cart_item.php"
          onsubmit="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">
      <input type="hidden" name="cart_item_id" value="<?= $i['cart_item_id'] ?>">
      <button class="remove-btn">❌</button>
    </form>
  </div>
<?php endforeach; endif; ?>
</div>

<div class="cart-total">
  Tổng: <?= number_format($total) ?> VNĐ
</div>


 <form method="get" action="checkout.php">
  <button type="submit" class="checkout-btn">
    💳 Thanh toán
  </button>
</form>

</div>

<!-- ================= NAVBAR ================= -->
<div class="navbar">
  <div class="logo">Coffee House</div>
  <div class="nav-right">
  <button class="icon-btn" onclick="toggleCart()">🛒</button>

  <div class="dropdown" id="userDrop">
    <button class="icon-btn" onclick="toggleUser()">👤</button>
    <div class="dropdown-menu">
      <a href="orders.php">Đơn hàng</a>
      <a href="change_password.php">Đổi mật khẩu</a>
      <form method="post" action="logout.php">
        <button>Đăng xuất</button>
      </form>
    </div>
  </div>
</div>
</div>


<!-- ================= CAROUSEL ================= -->
<div class="carousel">
  <div class="carousel-inner" id="carouselInner">
    <?php
    $slides = [
      ["Khám Phá Hương Vị Cà Phê","Trải nghiệm những tách cà phê thượng hạng","#menu","https://www.pixelstalk.net/wp-content/uploads/2016/05/Coffee-beans-cup-wallpaper-hd.jpg"],
      ["Không Gian Thư Giãn","Tận hưởng không gian ấm cúng","#","https://images.unsplash.com/photo-1509785307050-d4066910ec1e"],
      ["Ưu Đãi Đặc Biệt","Khám phá ưu đãi","#","https://images.unsplash.com/photo-1442512595331-e89e73853f31"]
    ];
    foreach($slides as $s):
    ?>
    <div class="carousel-item">
      <img src="<?= $s[3] ?>">
      <div class="carousel-overlay">
        <h2><?= $s[0] ?></h2>
        <p><?= $s[1] ?></p>
        <a href="<?= $s[2] ?>">Xem Menu</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <button class="prev" onclick="prevSlide()">❮</button>
  <button class="next" onclick="nextSlide()">❯</button>
</div>

<!-- ================= PRODUCTS ================= -->
<section class="products" id="menu">
<h2>Menu của chúng tôi</h2>
<div class="grid">
<?php
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
foreach($stmt as $p):
?>
<div class="card">
  <img src="<?= htmlspecialchars($p['image']) ?>">
  <h3><?= htmlspecialchars($p['name']) ?></h3>
  <p><?= htmlspecialchars($p['description']) ?></p>
  <div class="price"><?= number_format($p['price']) ?> VNĐ</div>
  <form method="post" action="add_to_cart.php">
  <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
  <input type="hidden" name="price" value="<?= $p['price'] ?>">
  <button type="submit">Thêm vào giỏ hàng</button>
</form>

</div>
<?php endforeach; ?>
</div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-grid">
    <div>
       <h4>Về Coffee House</h4>
            <p>Chúng tôi là điểm đến lý tưởng cho những người yêu thích cà phê chất lượng cao và không gian ấm cúng.</p>
    </div>
    <div>
      <h4>Liên kết</h4>
      <a href="#">Trang chủ</a>
      <a href="#menu">Menu</a>
    </div>
    <div>
      <h4>Liên hệ</h4>
      <p>📍 123 Đường ABC</p>
      <p>📞 0123 456 789</p>
    </div>
    <div class="social">
      <h4>Theo dõi</h4>
      <a href="#"><i class="bi bi-facebook"></i></a>
      <a href="#"><i class="bi bi-instagram"></i></a>
      <a href="#"><i class="bi bi-twitter"></i></a>
    </div>
  </div>
  <div class="copy">© 2024 Coffee House</div>
</footer>

<script>
let index = 0;
const inner = document.getElementById("carouselInner");
const total = inner.children.length;

function updateSlide() {
  inner.style.transform = `translateX(-${index*100}%)`;
}
function nextSlide(){ index=(index+1)%total; updateSlide(); }
function prevSlide(){ index=(index-1+total)%total; updateSlide(); }
setInterval(nextSlide,5000);

function toggleUser(){
  document.getElementById("userDrop").classList.toggle("open");
}
function toggleCart() {
  document.getElementById("cartSidebar").classList.toggle("open");
} 
</script>

</body>
</html>
