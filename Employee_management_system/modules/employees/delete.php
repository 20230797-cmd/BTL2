<?php
// modules/employees/delete.php
session_start();
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = "ID nhân viên không hợp lệ.";
    header("Location: read.php");
    exit;
}

try {
    $stmt = db()->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->execute([$id]);

    $_SESSION['success'] = "Xóa nhân viên thành công!";
} catch (Exception $e) {
    $_SESSION['error'] = "Lỗi khi xóa nhân viên: " . $e->getMessage();
}

header("Location: read.php");
exit;