<?php
session_start();
require_once __DIR__ . '/../core/Database.php';
$vnp = require __DIR__ . '/../config/vnpay.php';

$inputData = $_GET;

/* ===== LẤY HASH ===== */
$vnp_SecureHash = $inputData['vnp_SecureHash'] ?? '';
unset($inputData['vnp_SecureHash'], $inputData['vnp_SecureHashType']);

/* ===== SORT ===== */
ksort($inputData);

/* ===== TẠO HASH LẠI (KHÔNG urlencode) ===== */
$hashData = [];
foreach ($inputData as $key => $value) {
    if ($value === null || $value === '') continue;
    $hashData[] = $key . "=" . $value;
}

$secureHash = hash_hmac(
    'sha512',
    implode('&', $hashData),
    $vnp['vnp_HashSecret']
);

/* ===== SO SÁNH HASH ===== */
if ($secureHash !== $vnp_SecureHash) {
    exit('INVALID_SIGNATURE');
}

$orderId = $inputData['vnp_TxnRef'];
$responseCode = $inputData['vnp_ResponseCode'];

$pdo = Database::getInstance();

/* ===== KẾT QUẢ THANH TOÁN ===== */
if ($responseCode === '00') {
    $pdo->prepare("UPDATE transactions SET status='Đã xác nhận' WHERE id=?")
        ->execute([$orderId]);

    // Xóa giỏ
    if (isset($_SESSION['user']['id'])) {
        clearCart($pdo, $_SESSION['user']['id']);
    }

} else {
    $pdo->prepare("UPDATE transactions SET status='Đã huỷ' WHERE id=?")
        ->execute([$orderId]);
}

header("Location: ../../frontend/order_success.php?id=$orderId");
exit;

/* ===== HÀM ===== */
function clearCart($pdo, $userId) {
    $pdo->prepare("
        DELETE ci FROM cart_items ci
        JOIN carts c ON ci.cart_id = c.id
        WHERE c.user_id=?
    ")->execute([$userId]);
}
