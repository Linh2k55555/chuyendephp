<?php
require_once __DIR__ . '/../core/Database.php';
header("Content-Type: application/json; charset=utf-8");

try {
    $pdo = Database::getInstance();

    // ✅ THÊM description
    $stmt = $pdo->query("
        SELECT id, name, price, description, image
        FROM products
        ORDER BY id DESC
    ");

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Throwable $e) {
    echo json_encode([]);
}
