<?php
session_start();
if (isset($_SESSION['user'])) {
  header("Location: home2.php");
  exit;
}

$json = @file_get_contents("http://localhost/php-shop/backend/product/controller.php");
$products = json_decode($json, true);
if (!is_array($products)) $products = [];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Coffee House</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

<style>
/* ================= GOOGLE FONT ================= */
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&display=swap');

/* ================= RESET ================= */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: "Playfair Display", serif;
  background: #ffffff;
  color: #1f1f1f;
}

/* ================= NAVBAR ================= */
.navbar {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  padding: 18px 60px;
  display: flex;
  justify-content: space-between;
  align-items: center;

  background: rgba(20, 12, 8, 0.22);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);

  border-bottom: 1px solid rgba(255,255,255,0.08);
  transition: background 0.4s ease;
  z-index: 1000;
}

.navbar.scrolled {
  background: rgba(20, 12, 8, 0.45);
}

.logo {
  color: #ffffff;
  font-size: 26px;
  font-weight: 600;
  text-decoration: underline;
}

.nav-links a {
  color: #ffffff;
  font-size: 14px;
  margin-left: 22px;
  text-decoration: none;
  opacity: 0.9;
  transition: opacity 0.3s ease;
}

.nav-links a:hover {
  opacity: 1;
}

/* ================= CAROUSEL ================= */
.carousel {
  height: 520px;
  position: relative;
  overflow: hidden;
}

.slide {
  position: absolute;
  inset: 0;
  background-size: cover;
  background-position: center;
  opacity: 0;
  transition: opacity 1s ease-in-out;
}

.slide.active {
  opacity: 1;
}

/* ================= BANNER OVERLAY ================= */
.overlay {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background: rgba(0,0,0,0.55);
  padding: 40px 60px;
  border-radius: 12px;
  text-align: center;
  color: #ffffff;
  max-width: 520px;
}

.overlay h2 {
  font-size: 26px;
  font-weight: 600;
  margin-bottom: 10px;
}

.overlay p {
  font-size: 15px;
  line-height: 1.6;
  margin-bottom: 18px;
}

/* ================= BUTTON ================= */
.btn {
  background: #d8922b;
  color: #ffffff;
  padding: 10px 26px;
  border-radius: 6px;
  font-size: 14px;
  text-decoration: none;
  display: inline-block;
  transition: background 0.3s ease;
}

.btn:hover {
  background: #c57f18;
}

/* ================= PRODUCTS ================= */
.products {
  padding: 120px 60px 80px;
  text-align: center;
}

.products h2 {
  font-size: 22px;
  font-weight: 600;
  margin-bottom: 60px;
  letter-spacing: 0.4px;
}

/* GRID – MAX 5 PER ROW */
.grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 25px;
  max-width: 1300px;
  margin: 0 auto;
}

/* CARD */
.card {
  background: #ffffff;
  padding: 12px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 22px rgba(0,0,0,0.15);
}

.card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 8px;
  margin-bottom: 10px;
}

.card h3 {
  font-size: 15px;
  font-weight: 600;
  margin-bottom: 6px;
}

.card p {
  font-size: 13px;
  line-height: 1.5;
  color: #555;
}

.card p:last-of-type {
  font-size: 14px;
  font-weight: 600;
  color: #d8922b;
  margin: 10px 0;
}

.card .btn {
  width: 100%;
  padding: 9px 0;
  font-size: 13px;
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

<!-- NAVBAR -->
<div class="navbar" id="navbar">
  <div class="logo">Coffee House</div>
  <div class="nav-links">
    <a href="#">Trang chủ</a>
    <a href="#menu">Menu</a>
    <a href="auth/login.php">Đăng nhập</a>
    <a href="auth/register.php">Đăng ký</a>
  </div>
</div>

<!-- CAROUSEL -->
<div class="carousel">
  <div class="slide active" style="background-image:url('https://www.pixelstalk.net/wp-content/uploads/2016/05/Coffee-beans-cup-wallpaper-hd.jpg')">
    <div class="overlay">
      <h2>Khám Phá Hương Vị Cà Phê</h2>
      <p>Trải nghiệm những tách cà phê thượng hạng</p>
      <a href="#menu" class="btn">Xem Menu</a>
    </div>
  </div>

  <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1509785307050-d4066910ec1e')">
    <div class="overlay">
      <h2>Không Gian Thư Giãn</h2>
      <p>Ấm cúng – yên tĩnh – tinh tế</p>
    </div>
  </div>

  <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1442512595331-e89e73853f31')">
    <div class="overlay">
      <h2>Ưu Đãi Đặc Biệt</h2>
      <p>Ưu đãi hấp dẫn dành riêng cho thành viên</p>
    </div>
  </div>
</div>

<!-- PRODUCTS -->
<section class="products" id="menu">
  <h2>Menu của chúng tôi</h2>
  <div class="grid">
    <?php foreach($products as $p): ?>
      <div class="card">
        <?php if (!empty($p['image'])): ?>
          <img src="<?= htmlspecialchars($p['image']) ?>">
        <?php endif; ?>
        <h3><?= htmlspecialchars($p['name']) ?></h3>
        <p><?= number_format($p['price']) ?> VNĐ</p>
        <a class="btn" onclick="alert('Bạn cần đăng nhập để thêm vào giỏ hàng')">🛒 Thêm vào giỏ</a>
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
/* navbar scroll */
window.addEventListener("scroll", () => {
  document.getElementById("navbar")
    .classList.toggle("scrolled", window.scrollY > 50);
});

/* slider */
let index = 0;
const slides = document.querySelectorAll(".slide");
setInterval(() => {
  slides[index].classList.remove("active");
  index = (index + 1) % slides.length;
  slides[index].classList.add("active");
}, 5000);
</script>

</body>
</html>
