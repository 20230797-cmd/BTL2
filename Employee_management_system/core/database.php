<?php
// core/database.php

define('DB_HOST', 'localhost');
define('DB_NAME', 'employee_management');
define('DB_USER', 'root');          // thay bằng user thật của bạn
define('DB_PASS', '');              // thay bằng password thật
define('DB_CHARSET', 'utf8mb4');

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    // Trong production → ghi log thay vì hiển thị
    die("Kết nối database thất bại: " . $e->getMessage());
}

// Hàm helper lấy PDO instance
function db() {
    global $pdo;
    return $pdo;
}