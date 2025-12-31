<?php
session_start();
require_once __DIR__ . '/../../backend/core/Database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $pdo = Database::getInstance();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password'])) {
        $error = 'Sai email hoặc mật khẩu';
    } else {

        $_SESSION['user'] = [
            'id'       => $user['id'],
            'email'    => $user['email'],
            'username' => $user['username'],
            'role'     => $user['role']
        ];

        if ($user['role'] === 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../home2.php");
        }
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đăng nhập</title>

<style>
* {
  box-sizing: border-box;
  font-family: "Segoe UI", Tahoma, sans-serif;
}

body {
  margin: 0;
  height: 100vh;
  background: #f4f4f4;
  display: flex;
  justify-content: center;
  align-items: center;
}

/* ===== CONTAINER ===== */
.login-container {
  background: white;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  width: 400px;
  text-align: center;
}

/* ===== TITLE ===== */
.login-container h1 {
  margin-bottom: 20px;
  color: #333;
}

/* ===== INPUT GROUP ===== */
.input-group {
  display: flex;
  align-items: center;
  background: #f9f9f9;
  border: 1px solid #ddd;
  padding: 10px;
  border-radius: 5px;
  margin-bottom: 15px;
}

.input-group input {
  border: none;
  background: transparent;
  width: 100%;
  font-size: 16px;
  outline: none;
}

/* ===== BUTTON ===== */
button {
  width: 100%;
  padding: 12px;
  font-size: 16px;
  font-weight: bold;
  color: white;
  background: #007bff;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  transition: background 0.3s;
}

button:hover {
  background: #0056b3;
}

/* ===== ERROR ===== */
.error {
  color: red;
  margin-bottom: 15px;
}

/* ===== LINKS ===== */
.extra-links {
  margin-top: 15px;
  font-size: 14px;
}

.extra-links a {
  color: #007bff;
  text-decoration: none;
}

.extra-links a:hover {
  text-decoration: underline;
}
</style>
</head>

<body>

<div class="login-container">
  <h1>Đăng nhập</h1>

  <?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="input-group">
      <input type="email" name="email" placeholder="Nhập email" required>
    </div>

    <div class="input-group">
      <input type="password" name="password" placeholder="Nhập mật khẩu" required>
    </div>

    <button type="submit">Đăng nhập</button>
  </form>

  <div class="extra-links">
    <p><a href="forgot.php">Quên mật khẩu?</a></p>
    <p>Bạn chưa có tài khoản? <a href="register.php">Đăng ký</a></p>
  </div>
</div>

</body>
</html>
