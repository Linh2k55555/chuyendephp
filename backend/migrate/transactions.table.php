<?php
$pdo->exec("
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(150),
    phone_number VARCHAR(20),
    address TEXT,
    ward VARCHAR(100),
    district VARCHAR(100),
    city VARCHAR(100),
    total DECIMAL(12,2),
    payment_method VARCHAR(50),
    status ENUM(
        'Chờ xác nhận',
        'Đã xác nhận',
        'Đang giao',
        'Đã huỷ',
        'Đã giao'
    ) DEFAULT 'Chờ xác nhận',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)
        REFERENCES users(id)
)
");
