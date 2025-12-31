<?php
session_start();

/**
 * Xoá toàn bộ dữ liệu session
 */
$_SESSION = [];

/**
 * Xoá cookie session
 */
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

/**
 * Huỷ session
 */
session_destroy();

/**
 * Chuyển về trang login
 */
header("Location: auth/login.php");
exit;
