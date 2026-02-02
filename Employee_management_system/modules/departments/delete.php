<?php
// modules/departments/delete.php
session_start();  // Đảm bảo session được khởi tạo

require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = "ID phòng ban không hợp lệ.";
    header("Location: read.php");
    exit;
}

try {
    // Kiểm tra số nhân viên trong phòng ban
    $stmt = db()->prepare("SELECT COUNT(*) FROM employees WHERE department_id = ?");
    $stmt->execute([$id]);
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        $_SESSION['error'] = "Không thể xóa phòng ban vì vẫn còn $count nhân viên thuộc phòng ban này. Hãy chuyển nhân viên sang phòng khác trước.";
    } else {
        // Thực hiện xóa
        $stmt = db()->prepare("DELETE FROM departments WHERE id = ?");
        $stmt->execute([$id]);

        $_SESSION['success'] = "Xóa phòng ban thành công!";
    }
} catch (Exception $e) {
    $_SESSION['error'] = "Lỗi khi xóa phòng ban: " . $e->getMessage();
}

// Redirect về danh sách
header("Location: read.php");
exit;