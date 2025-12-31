<?php
use Core\Mailer;

require_once __DIR__ . '/Mailer.php';

function sendOrderStatusMail($email, $orderId, $status)
{
    $subject = "Cập nhật trạng thái đơn hàng #$orderId";

    $content = "
Xin chào,

Đơn hàng #$orderId của bạn đã được cập nhật trạng thái:

👉 Trạng thái mới: $status

Cảm ơn bạn đã mua sắm tại Coffee House ❤️
";

    return Mailer::sendTextMail($email, $subject, $content);
}
