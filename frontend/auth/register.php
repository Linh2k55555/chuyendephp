<?php
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $payload = [
    'email'    => trim($_POST['email'] ?? ''),
    'username' => trim($_POST['username'] ?? ''),
    'password' => $_POST['password'] ?? '',
    'confirm'  => $_POST['confirm'] ?? '',
    'age'      => isset($_POST['age']) ? (int)$_POST['age'] : null
  ];

  if ($payload['age'] === null || $payload['age'] <= 0) {
    $error = '❌ Tuổi không hợp lệ';
  } elseif ($payload['password'] !== $payload['confirm']) {
    $error = '❌ Mật khẩu xác nhận không khớp';
  } else {

    $context = stream_context_create([
      'http' => [
        'method'        => 'POST',
        'header'        => "Content-Type: application/json",
        'content'       => json_encode($payload),
        'ignore_errors' => true
      ]
    ]);

    $res = file_get_contents(
      "http://localhost:8000/backend/user/controller.php?action=register",
      false,
      $context
    );

    $json = json_decode($res, true);

    if (isset($json['msg']) && $json['msg'] === 'OTP_SENT') {
      header("Location: verify_otp.php?email=" . urlencode($payload['email']));
      exit;
    } else {
      $error = '❌ ' . ($json['msg'] ?? 'Đăng ký thất bại');
    }
  }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đăng ký</title>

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
.register-container {
  background: white;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  width: 400px;
  text-align: center;
}

/* ===== TITLE ===== */
.register-container h1 {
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

<div class="register-container">
  <h1>Đăng ký</h1>

  <?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="input-group">
      <input type="text" name="username" placeholder="Nhập tên người dùng" required>
    </div>

    <div class="input-group">
      <input type="email" name="email" placeholder="Nhập email" required>
    </div>

    <div class="input-group">
      <input type="password" name="password" placeholder="Nhập mật khẩu" required>
    </div>

    <div class="input-group">
      <input type="password" name="confirm" placeholder="Xác nhận mật khẩu" required>
    </div>

    <div class="input-group">
      <input type="number" name="age" placeholder="Nhập tuổi" min="1" required>
    </div>

    <button type="submit">Đăng ký</button>
  </form>

  <div class="extra-links">
    <p>Bạn đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
  </div>
</div>

</body>
</html>
