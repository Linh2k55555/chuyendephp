<?php
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $email = trim($_POST['email'] ?? '');

  if (!$email) {
    $error = '❌ Vui lòng nhập email';
  } else {

    $context = stream_context_create([
      'http'=>[
        'method'=>'POST',
        'header'=>"Content-Type: application/json",
        'content'=>json_encode([
          'email'=>$email
        ]),
        'ignore_errors' => true
      ]
    ]);

    $res = file_get_contents(
  "http://localhost:8000/user/controller.php?action=forgot",
  false,
  $context
);


    if ($res === false) {
      $error = '❌ Không thể kết nối tới server.';
    } else {
      $json = json_decode($res, true);

      if (isset($json['msg']) && $json['msg'] === 'OTP_SENT') {
        header("Location: reset_password.php?email=" . urlencode($email));
        exit;
      } else {
        $error = '❌ ' . ($json['msg'] ?? 'Không thể gửi yêu cầu. Vui lòng thử lại.');
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quên mật khẩu</title>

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

.form-box {
  background: white;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  text-align: center;
  width: 400px;
}

.form-box h1 {
  margin-bottom: 10px;
  color: #333;
}

.desc {
  color: #666;
  font-size: 14px;
  margin-bottom: 20px;
}

.input-group {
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

button {
  width: 100%;
  padding: 12px;
  font-size: 16px;
  font-weight: bold;
  color: white;
  background: #28a745;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

button:hover {
  background: #218838;
}

.error {
  color: red;
  margin-bottom: 15px;
}
</style>

<script>
function confirmSend() {
  return confirm("Bạn có chắc muốn gửi yêu cầu đặt lại mật khẩu?");
}
</script>
</head>

<body>

<div class="form-box">
  <h1>Quên mật khẩu</h1>
  <p class="desc">Nhập email của bạn để nhận mã OTP đặt lại mật khẩu</p>

  <?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post" onsubmit="return confirmSend()">
    <div class="input-group">
      <input type="email" name="email" placeholder="Nhập email của bạn" required>
    </div>

    <button type="submit">Gửi yêu cầu</button>
  </form>

  <p style="margin-top:15px">
    <a href="login.php">Quay lại đăng nhập</a>
  </p>
</div>

</body>
</html>
