<?php
session_start();
require_once __DIR__ . '/../core/Database.php';

if (
    !isset($_SESSION['user']) ||
    $_SESSION['user']['role'] !== 'admin'
) {
    http_response_code(403);
    exit('Forbidden');
}

$pdo = Database::getInstance();
$action = $_GET['action'] ?? '';

/**
 * Chuyển ảnh sang Base64
 */
function imageToBase64($file) {
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $mime = mime_content_type($file['tmp_name']);
    $allowed = ['image/jpeg','image/png','image/gif','image/webp'];

    if (!in_array($mime, $allowed)) {
        return null;
    }

    $data = file_get_contents($file['tmp_name']);
    return 'data:' . $mime . ';base64,' . base64_encode($data);
}

switch ($action) {

    // ======================
    // THÊM SẢN PHẨM
    // ======================
    case 'add':
        $imageBase64 = imageToBase64($_FILES['image'] ?? null);

        $pdo->prepare("
            INSERT INTO products (name, price, description, image)
            VALUES (?, ?, ?, ?)
        ")->execute([
            $_POST['name'],
            $_POST['price'],
            $_POST['description'],
            $imageBase64
        ]);

        header("Location: ../../frontend/admin/products.php");
        exit;

    // ======================
    // CẬP NHẬT SẢN PHẨM
    // ======================
    case 'update':
        $id = $_POST['id'] ?? null;
        if (!$id) die('Thiếu ID');

        // Giữ ảnh cũ
        $imageBase64 = $_POST['old_image'] ?? null;

        // Nếu chọn ảnh mới
        if (!empty($_FILES['image']['name'])) {
            $newImage = imageToBase64($_FILES['image']);
            if ($newImage) {
                $imageBase64 = $newImage;
            }
        }

        $pdo->prepare("
            UPDATE products
            SET name=?, price=?, description=?, image=?
            WHERE id=?
        ")->execute([
            $_POST['name'],
            $_POST['price'],
            $_POST['description'],
            $imageBase64,
            $id
        ]);

        header("Location: ../../frontend/admin/products.php");
        exit;

    // ======================
    // XÓA SẢN PHẨM
    // ======================
    case 'delete':
        $pdo->prepare("DELETE FROM products WHERE id=?")
            ->execute([$_GET['id']]);

        header("Location: ../../frontend/admin/products.php");
        exit;

    default:
        http_response_code(404);
        echo "Action not found";
}
