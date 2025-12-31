<?php
session_start();
require_once __DIR__ . '/../core/Database.php';

header("Content-Type: application/json; charset=utf-8");

/* ===== CHỈ ADMIN ===== */
if (
    !isset($_SESSION['user']) ||
    ($_SESSION['user']['role'] ?? '') !== 'admin'
) {
    http_response_code(401);
    echo json_encode(['error' => 'UNAUTHORIZED']);
    exit;
}

$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

try {
    $pdo = Database::getInstance();

    /* ===== QUERY ĐÃ FIX TIMEZONE ===== */
    $stmt = $pdo->prepare("
        SELECT 
            MONTH(CONVERT_TZ(created_at, '+00:00', '+07:00')) AS month,
            SUM(total) AS revenue
        FROM transactions
        WHERE 
            YEAR(CONVERT_TZ(created_at, '+00:00', '+07:00')) = ?
            AND status IN ('Đã xác nhận', 'Đang giao', 'Đã giao')
        GROUP BY MONTH(CONVERT_TZ(created_at, '+00:00', '+07:00'))
        ORDER BY month
    ");
    $stmt->execute([$year]);

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /* ===== ĐẢM BẢO ĐỦ 12 THÁNG ===== */
    $data = [];
    for ($m = 1; $m <= 12; $m++) {
        $data[$m] = 0;
    }

    foreach ($rows as $r) {
        $data[(int)$r['month']] = (float)$r['revenue'];
    }

    echo json_encode([
        'year' => $year,
        'data' => $data
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'SERVER_ERROR',
        'message' => $e->getMessage()
    ]);
}
