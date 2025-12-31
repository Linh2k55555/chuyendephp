<?php
session_start();

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../config/vnpay.php';

if (!isset($_SESSION['user'])) {
    exit('LOGIN_REQUIRED');
}

$pdo = Database::getInstance();
$user = $_SESSION['user'];
$vnp  = include __DIR__ . '/../config/vnpay.php';

/* ================== TÍNH TỔNG GIỎ ================== */
$stmt = $pdo->prepare("
    SELECT SUM(ci.price * ci.quantity)
    FROM cart_items ci
    JOIN carts c ON ci.cart_id = c.id
    WHERE c.user_id = ?
");
$stmt->execute([$user['id']]);
$total = (int)$stmt->fetchColumn();

if ($total <= 0) {
    exit('CART_EMPTY');
}

/* ================== TẠO ĐƠN ================== */
$stmt = $pdo->prepare("
    INSERT INTO transactions (user_id, total, payment_method, status)
    VALUES (?, ?, 'VNPAY', 'Chờ xác nhận')
");
$stmt->execute([$user['id'], $total]);

$orderId = $pdo->lastInsertId();

/* ================== TẠO LINK VNPAY ================== */
$vnp_TxnRef = (string)$orderId;
$vnp_Amount = $total * 100; // BẮT BUỘC *100
$vnp_IpAddr = $_SERVER['REMOTE_ADDR'];

$inputData = [
    "vnp_Version"     => "2.1.0",
    "vnp_TmnCode"     => $vnp['vnp_TmnCode'],
    "vnp_Amount"     => $vnp_Amount,
    "vnp_Command"    => "pay",
    "vnp_CreateDate" => date('YmdHis'),
    "vnp_CurrCode"   => "VND",
    "vnp_IpAddr"     => $vnp_IpAddr,
    "vnp_Locale"     => "vn",
    "vnp_OrderInfo"  => "Thanh toan don hang #{$vnp_TxnRef}",
    "vnp_OrderType"  => "other",
    "vnp_ReturnUrl"  => $vnp['vnp_Returnurl'],
    "vnp_TxnRef"     => $vnp_TxnRef
];

/* 1️⃣ SORT */
ksort($inputData);

/* 2️⃣ TẠO HASH STRING (KHÔNG urlencode) */
$hashData = [];
$query    = [];

foreach ($inputData as $key => $value) {
    $hashData[] = $key . "=" . $value;
    $query[]    = urlencode($key) . "=" . urlencode($value);
}

/* 3️⃣ HASH */
$vnpSecureHash = hash_hmac(
    'sha512',
    implode('&', $hashData),
    $vnp['vnp_HashSecret']
);

/* 4️⃣ URL CUỐI */
$vnpUrl = $vnp['vnp_Url']
        . '?' . implode('&', $query)
        . '&vnp_SecureHash=' . $vnpSecureHash;

/* 5️⃣ REDIRECT */
header("Location: $vnpUrl");
exit;
