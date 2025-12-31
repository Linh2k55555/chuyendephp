<?php
session_start();
require_once __DIR__ . '/../core/Database.php';
$vnp = require __DIR__ . '/../config/vnpay.php';

if (!isset($_SESSION['user'])) {
    exit('LOGIN_REQUIRED');
}

$pdo  = Database::getInstance();
$user = $_SESSION['user'];
$data = $_POST;

/* ===== TÍNH TỔNG TIỀN TỪ DB (CHỐNG SỬA GIÁ) ===== */
$stmt = $pdo->prepare("
    SELECT SUM(ci.price * ci.quantity)
    FROM cart_items ci
    JOIN carts c ON ci.cart_id = c.id
    WHERE c.user_id=?
");
$stmt->execute([$user['id']]);
$total = (int)$stmt->fetchColumn();

if ($total <= 0) {
    exit('CART_EMPTY');
}

/* ===== TẠO ĐƠN HÀNG ===== */
$stmt = $pdo->prepare("
    INSERT INTO transactions
    (user_id, full_name, phone_number, address, ward, district, city, total, payment_method, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Chờ xác nhận')
");

$stmt->execute([
    $user['id'],
    trim($data['full_name'] ?? ''),
    trim($data['phone'] ?? ''),
    trim($data['address'] ?? ''),
    trim($data['ward'] ?? ''),
    trim($data['district'] ?? ''),
    trim($data['city'] ?? ''),
    $total,
    $data['payment_method']
]);

$orderId = $pdo->lastInsertId();

/* ===== THANH TOÁN COD ===== */
if ($data['payment_method'] === 'COD') {
    clearCart($pdo, $user['id']);
    header("Location: ../../frontend/order_success.php?id=$orderId");
    exit;
}

/* ===== THANH TOÁN VNPAY ===== */
$vnp_TxnRef = (string)$orderId;
$vnp_Amount = $total * 100;

$inputData = [
    "vnp_Version"     => "2.1.0",
    "vnp_TmnCode"     => $vnp['vnp_TmnCode'],
    "vnp_Amount"     => $vnp_Amount,
    "vnp_Command"    => "pay",
    "vnp_CreateDate" => date('YmdHis'),
    "vnp_CurrCode"   => "VND",
    "vnp_IpAddr"     => $_SERVER['REMOTE_ADDR'],
    "vnp_Locale"     => "vn",
    "vnp_OrderInfo"  => "Thanh toan don hang #".$vnp_TxnRef,
    "vnp_OrderType"  => "other",
    "vnp_ReturnUrl"  => $vnp['vnp_Returnurl'],
    "vnp_TxnRef"     => $vnp_TxnRef
];

/* ===== SORT KEY ===== */
ksort($inputData);

/* ===== TẠO HASH & QUERY (CHUẨN VNPAY) ===== */
$hashData = [];
$query    = [];

foreach ($inputData as $key => $value) {
    if ($value === null || $value === '') continue;

    // ❗ HASH: KHÔNG urlencode
    $hashData[] = $key . "=" . $value;

    // ❗ QUERY: CÓ urlencode
    $query[] = urlencode($key) . "=" . urlencode($value);
}

$vnpSecureHash = hash_hmac(
    'sha512',
    implode('&', $hashData),
    $vnp['vnp_HashSecret']
);

$vnpUrl = $vnp['vnp_Url']
        . '?' . implode('&', $query)
        . '&vnp_SecureHash=' . $vnpSecureHash;

header("Location: $vnpUrl");
exit;

/* ===== HÀM ===== */
function clearCart($pdo, $userId) {
    $pdo->prepare("
        DELETE ci FROM cart_items ci
        JOIN carts c ON ci.cart_id = c.id
        WHERE c.user_id=?
    ")->execute([$userId]);
}
