<?php
// modules/promotions/delete.php
session_start();
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = "ID bản ghi không hợp lệ.";
    header("Location: read.php");
    exit;
}

try {
    $stmt = db()->prepare("DELETE FROM promotions WHERE id = ?");
    $stmt->execute([$id]);

    $_SESSION['success'] = "Xóa bản ghi thăng chức thành công!";
} catch (Exception $e) {
    $_SESSION['error'] = "Lỗi khi xóa: " . $e->getMessage();
}

header("Location: read.php");
exit;