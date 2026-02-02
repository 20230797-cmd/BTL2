<?php
// modules/attendance/action.php
session_start();
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../pages/login.php");
    exit;
}

// Lấy ID nhân viên dựa trên email của user đang đăng nhập
// (Giả sử email trong bảng users trùng với email trong bảng employees)
$stmt = db()->prepare("SELECT id FROM employees WHERE email = ? LIMIT 1");
$stmt->execute([$_SESSION['username']]); // Hoặc dùng $_SESSION['email'] nếu bạn lưu email
$employee = $stmt->fetch();

if (!$employee) {
    $_SESSION['error'] = "Không tìm thấy thông tin nhân viên liên kết với tài khoản này!";
    header("Location: read.php");
    exit;
}

$emp_id = $employee['id'];
$today = date('Y-m-d');
$now = date('Y-m-d H:i:s');
$action = $_POST['action'] ?? '';

try {
    if ($action === 'check_in') {
        // Kiểm tra xem hôm nay đã check-in chưa
        $check = db()->prepare("SELECT id FROM attendance WHERE employee_id = ? AND work_date = ?");
        $check->execute([$emp_id, $today]);
        
        if ($check->rowCount() > 0) {
            $_SESSION['error'] = "Bạn đã Check-in hôm nay rồi!";
        } else {
            $sql = "INSERT INTO attendance (employee_id, work_date, check_in_time) VALUES (?, ?, ?)";
            db()->prepare($sql)->execute([$emp_id, $today, $now]);
            $_SESSION['success'] = "Check-in thành công lúc " . date('H:i');
        }

    } elseif ($action === 'check_out') {
        // Cập nhật giờ ra cho bản ghi hôm nay
        $sql = "UPDATE attendance SET check_out_time = ? WHERE employee_id = ? AND work_date = ? AND check_out_time IS NULL";
        $stmt = db()->prepare($sql);
        $stmt->execute([$now, $emp_id, $today]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['success'] = "Check-out thành công lúc " . date('H:i');
        } else {
            $_SESSION['error'] = "Lỗi: Bạn chưa Check-in hoặc đã Check-out rồi!";
        }
    }
} catch (Exception $e) {
    $_SESSION['error'] = "Lỗi hệ thống: " . $e->getMessage();
}

header("Location: read.php");
exit;