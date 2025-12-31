<?php
require 'guard.php';
require_once __DIR__ . '/../backend/core/Database.php';

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $old     = $_POST['old'] ?? '';
    $new     = $_POST['new'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (strlen($new) < 6) {
        $error = 'Mật khẩu mới phải ít nhất 6 ký tự';
    } elseif ($new !== $confirm) {
        $error = 'Mật khẩu xác nhận không khớp';
    } else {
        $pdo = Database::getInstance();

        $stmt = $pdo->prepare("SELECT password FROM users WHERE id=?");
        $stmt->execute([$_SESSION['user']['id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($old, $user['password'])) {
            $error = 'Mật khẩu cũ không đúng';
        } else {
            $pdo->prepare("UPDATE users SET password=? WHERE id=?")
                ->execute([
                    password_hash($new, PASSWORD_BCRYPT),
                    $_SESSION['user']['id']
                ]);
            $msg = 'Cập nhật mật khẩu thành công!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Cập nhật mật khẩu</title>

<link rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<style>
body {
  margin:0;
  min-height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:#f4f4f4;
  font-family:Arial, sans-serif;
}

.container {
  width:100%;
  max-width:400px;
  background:#fff;
  padding:25px;
  border-radius:10px;
  box-shadow:0 4px 10px rgba(0,0,0,0.1);
  text-align:center;
}

h1 {
  margin-bottom:20px;
  color:#333;
}

.form-group {
  display:flex;
  align-items:center;
  border:1px solid #ccc;
  border-radius:5px;
  padding:10px;
  background:#f9f9f9;
  margin-bottom:15px;
}

.form-group i {
  color:#888;
  margin-right:10px;
}

.form-group input {
  border:none;
  outline:none;
  background:transparent;
  flex:1;
  font-size:1rem;
}

button {
  width:100%;
  padding:10px;
  border:none;
  border-radius:5px;
  background:#3498db;
  color:white;
  font-size:1rem;
  cursor:pointer;
  transition:.3s;
}

button:hover {
  background:#2980b9;
}

.message-success {
  color:green;
  margin-bottom:15px;
}

.message-error {
  color:red;
  margin-bottom:15px;
}

.back {
  display:block;
  margin-top:15px;
  color:#3498db;
  text-decoration:none;
}

.back:hover {
  text-decoration:underline;
}
</style>
</head>

<body>

<div class="container">
  <h1>Cập nhật mật khẩu</h1>

  <?php if ($msg): ?>
    <div class="message-success"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="message-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="form-group">
      <i class="fas fa-lock"></i>
      <input type="password" name="old" placeholder="Mật khẩu cũ" required>
    </div>

    <div class="form-group">
      <i class="fas fa-key"></i>
      <input type="password" name="new" placeholder="Mật khẩu mới" required>
    </div>

    <div class="form-group">
      <i class="fas fa-check"></i>
      <input type="password" name="confirm" placeholder="Xác nhận mật khẩu mới" required>
    </div>

    <button type="submit">Cập nhật mật khẩu</button>
  </form>

  <a class="back" href="home2.php">← Quay lại trang chủ</a>
</div>

</body>
</html>
