<form method="post">
OTP <input name="otp">
<button>Xác nhận</button>
</form>

<?php
if ($_POST) {
  file_get_contents(
    "http://localhost:8000/backend/user/controller.php?action=verify-otp",
    false,
    stream_context_create([
      'http'=>[
        'method'=>'POST',
        'header'=>"Content-Type: application/json",
        'content'=>json_encode([
          'email'=>$_GET['email'],
          'otp'=>$_POST['otp']
        ])
      ]
    ])
  );
  header("Location: login.php");
}
?>
