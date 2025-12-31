<?php
$email = $_GET['email'] ?? '';
$error = '';
$success = '';

if (!$email) {
  die("Thiếu email");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  if ($_POST['new'] !== $_POST['confirm']) {
    $error = '❌ Mật khẩu xác nhận không khớp';
  } else {

    $context = stream_context_create([
      'http'=>[
        'method'=>'POST',
        'header'=>"Content-Type: application/json",
        'content'=>json_encode([
          'email'   => $email,
          'otp'     => $_POST['otp'],
          'new'     => $_POST['new'],
          'confirm' => $_POST['confirm']
        ]),
        'ignore_errors' => true
      ]
    ]);

    $res = file_get_contents(
      "http://localhost:8000/user/controller.php?action=reset",
      false,
      $context
    );

    if ($res === false) {
      $error = '❌ Không thể kết nối tới server.';
    } else {
      $json = json_decode($res, true);

      if (isset($json['msg']) && $json['msg'] === 'RESET_SUCCESS') {
        $success = '✅ Mật khẩu đã được cập nhật. Đang chuyển về đăng nhập...';
        header("refresh:2;url=login.php");
      } else {
        $error = '❌ ' . ($json['msg'] ?? 'Không thể đặt lại mật khẩu');
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đặt lại mật khẩu</title>

<style>
* {
  box-sizing: border-box;
  font-family: "Segoe UI", Tahoma, sans-serif;
}

body {
  margin: 0;
  height: 100vh;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  display: flex;
  justify-content: center;
  align-items: center;
}

/* ===== CONTAINER ===== */
.container {
  width: 100%;
  max-width: 420px;
  padding: 20px;
}

/* ===== GLASS CARD ===== */
.form-box {
  background: rgba(255,255,255,0.12);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border-radius: 20px;
  padding: 40px;
  box-shadow: 0 8px 32px rgba(31,38,135,0.37);
  color: #fff;
  text-align: center;
}

/* ===== TITLE ===== */
.form-box h1 {
  margin-bottom: 20px;
  font-size: 1.8rem;
}

/* ===== INPUT ===== */
.form-box input {
  width: 100%;
  padding: 12px;
  margin-bottom: 15px;
  border-radius: 8px;
  border: none;
  font-size: 1rem;
  outline: none;
  background: rgba(255,255,255,0.95);
}

/* ===== BUTTON ===== */
.form-box button {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 8px;
  font-size: 1.1rem;
  font-weight: bold;
  cursor: pointer;
  background: linear-gradient(45deg, #667eea, #764ba2);
  color: white;
  transition: all 0.3s ease;
}

.form-box button:hover {
  background: linear-gradient(45deg, #764ba2, #667eea);
  transform: scale(1.05);
}

/* ===== MESSAGE ===== */
.error {
  color: #ffdddd;
  margin-bottom: 15px;
  font-size: 14px;
}

.success {
  color: #d4ffea;
  margin-bottom: 15px;
  font-size: 14px;
}
</style>
</head>

<body>

<div class="container">
  <div class="form-box">
    <h1>Đặt lại mật khẩu</h1>

    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if (!$success): ?>
    <form method="post">
      <input type="text" name="otp" placeholder="Nhập mã OTP" required>
      <input type="password" name="new" placeholder="Nhập mật khẩu mới" required>
      <input type="password" name="confirm" placeholder="Nhập lại mật khẩu" required>
      <button type="submit">Đặt lại mật khẩu</button>
    </form>
    <?php endif; ?>

  </div>
</div>

</body>
</html>
