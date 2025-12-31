<?php
session_start();
require_once __DIR__ . '/../core/Database.php';
header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['msg' => 'LOGIN_REQUIRED']);
    exit;
}

$pdo = Database::getInstance();
$userId = $_SESSION['user']['id'];
$action = $_GET['action'] ?? '';

function getCartId($pdo, $userId) {
    $stmt = $pdo->prepare("SELECT id FROM carts WHERE user_id=?");
    $stmt->execute([$userId]);
    $cartId = $stmt->fetchColumn();

    if (!$cartId) {
        $pdo->prepare("INSERT INTO carts (user_id) VALUES (?)")
            ->execute([$userId]);
        $cartId = $pdo->lastInsertId();
    }
    return $cartId;
}

switch ($action) {

    // ================= ADD TO CART =================
    case 'add':
        $productId = $_POST['product_id'];
        $price = $_POST['price'];

        $cartId = getCartId($pdo, $userId);

        $stmt = $pdo->prepare("
            SELECT id FROM cart_items
            WHERE cart_id=? AND product_id=?
        ");
        $stmt->execute([$cartId, $productId]);
        $itemId = $stmt->fetchColumn();

        if ($itemId) {
            $pdo->prepare("
                UPDATE cart_items
                SET quantity = quantity + 1
                WHERE id=?
            ")->execute([$itemId]);
        } else {
            $pdo->prepare("
                INSERT INTO cart_items (cart_id, product_id, quantity, price)
                VALUES (?, ?, 1, ?)
            ")->execute([$cartId, $productId, $price]);
        }

        echo json_encode(['msg' => 'ADDED']);
        break;

    // ================= LIST CART =================
    case 'list':
        $stmt = $pdo->prepare("
            SELECT ci.id, p.name, ci.price, ci.quantity
            FROM cart_items ci
            JOIN carts c ON ci.cart_id = c.id
            JOIN products p ON ci.product_id = p.id
            WHERE c.user_id=?
        ");
        $stmt->execute([$userId]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    // ================= UPDATE QTY =================
    case 'update':
        $pdo->prepare("
            UPDATE cart_items
            SET quantity=?
            WHERE id=?
        ")->execute([
            max(1, (int)$_POST['quantity']),
            $_POST['id']
        ]);

        echo json_encode(['msg' => 'UPDATED']);
        break;

    // ================= DELETE ITEM =================
    case 'delete':
        $pdo->prepare("DELETE FROM cart_items WHERE id=?")
            ->execute([$_POST['id']]);

        echo json_encode(['msg' => 'DELETED']);
        break;

    default:
        http_response_code(400);
        echo json_encode(['msg' => 'INVALID_ACTION']);
}
