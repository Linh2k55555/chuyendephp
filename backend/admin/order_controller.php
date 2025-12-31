<?php
session_start();

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/mailadmin.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    exit('Forbidden');
}

$pdo = Database::getInstance();

$id     = $_POST['id'] ?? null;
$status = $_POST['status'] ?? null;

if (!$id || !$status) {
    die('Thiếu dữ liệu');
}

/* ===== LẤY ĐƠN + EMAIL USER ===== */
$stmt = $pdo->prepare("
    SELECT t.status, u.email
    FROM transactions t
    JOIN users u ON t.user_id = u.id
    WHERE t.id = ?
");
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die('Đơn hàng không tồn tại');
}

/* ===== LUỒNG TRẠNG THÁI HỢP LỆ ===== */
$valid = [
    'Chờ xác nhận' => ['Đã xác nhận'],
    'Đã xác nhận' => ['Đang giao'],
    'Đang giao'   => ['Đã giao'],
];

if (!isset($valid[$order['status']]) || !in_array($status, $valid[$order['status']])) {
    die('Trạng thái không hợp lệ');
}

/* ===== UPDATE ===== */
$pdo->prepare("UPDATE transactions SET status=? WHERE id=?")
    ->execute([$status, $id]);

/* ===== GỬI EMAIL ===== */
sendOrderStatusMail($order['email'], $id, $status);

header("Location: ../../frontend/admin/orders.php");
exit;
