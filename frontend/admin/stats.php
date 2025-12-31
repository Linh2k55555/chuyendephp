<?php
require 'guard_admin.php';
require_once __DIR__ . '/../../backend/core/Database.php';

$year = $_GET['year'] ?? date('Y');

$pdo = Database::getInstance();

/* QUERY ĐÃ FIX TIMEZONE + STATUS */
$stmt = $pdo->prepare("
    SELECT 
        MONTH(CONVERT_TZ(created_at,'+00:00','+07:00')) AS month,
        SUM(total) AS revenue
    FROM transactions
    WHERE 
        YEAR(CONVERT_TZ(created_at,'+00:00','+07:00')) = ?
        AND status IN ('Đã xác nhận','Đang giao','Đã giao')
    GROUP BY MONTH(CONVERT_TZ(created_at,'+00:00','+07:00'))
    ORDER BY month
");
$stmt->execute([$year]);

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* MAP ĐỦ 12 THÁNG */
$stats = array_fill(1, 12, 0);
foreach ($rows as $r) {
    $stats[(int)$r['month']] = (float)$r['revenue'];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>📊 Thống kê doanh thu</title>
<style>
body { font-family: Arial; background:#f4f4f4; padding:20px }
table { width:500px; background:#fff; border-collapse:collapse }
th, td { border:1px solid #ccc; padding:8px }
th { background:#eee }
td:first-child, th:first-child { text-align:center }
td:last-child { text-align:right }
</style>
</head>

<body>

<h2>📊 Thống kê doanh thu</h2>

<form method="get">
  Năm:
  <input type="number" name="year" value="<?= htmlspecialchars($year) ?>">
  <button>Xem</button>
</form>

<table>
<tr>
  <th>Tháng</th>
  <th>Doanh thu (VND)</th>
</tr>

<?php
$totalYear = 0;
for ($m = 1; $m <= 12; $m++):
  $rev = $stats[$m] ?? 0;
  $totalYear += $rev;
?>
<tr>
  <td><?= $m ?></td>
  <td><?= number_format($rev) ?></td>
</tr>
<?php endfor; ?>

<tr>
  <th>Tổng năm <?= htmlspecialchars($year) ?></th>
  <th><?= number_format($totalYear) ?></th>
</tr>
</table>

<p><a href="dashboard.php">⬅ Quay lại admin</a></p>

</body>
</html>
