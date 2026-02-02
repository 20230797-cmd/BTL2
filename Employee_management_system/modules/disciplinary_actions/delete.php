<?php
// modules/disciplinary_actions/delete.php
session_start();
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = "ID bản ghi không hợp lệ.";
    header("Location: read.php");
    exit;
}

try {
    $stmt = db()->prepare("DELETE FROM disciplinary_actions WHERE id = ?");
    $stmt->execute([$id]);

    $_SESSION['success'] = "Xóa kỷ luật thành công!";
} catch (Exception $e) {
    $_SESSION['error'] = "Lỗi khi xóa: " . $e->getMessage();
}

header("Location: read.php");
exit;