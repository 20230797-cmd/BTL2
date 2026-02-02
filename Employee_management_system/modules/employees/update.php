<?php
// modules/employees/update.php
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';
require_once __DIR__ . '/../../includes/header.php';

// 1. Kiểm tra đăng nhập và tham số ID
if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: read.php");
    exit;
}

$id = (int)$_GET['id'];

try {
    // 2. Lấy thông tin nhân viên hiện tại
    $stmt = db()->prepare("SELECT * FROM employees WHERE id = ?");
    $stmt->execute([$id]);
    $emp = $stmt->fetch();

    if (!$emp) {
        header("Location: read.php");
        exit;
    }

    // 3. Lấy danh sách phòng ban
    $stmt = db()->query("SELECT id, name FROM departments ORDER BY name ASC");
    $departments = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Không tìm thấy nhân viên.";
}

$success = '';
$error = $error ?? '';

// 4. Xử lý khi bấm nút Cập nhật
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name     = trim($_POST['first_name'] ?? '');
    $last_name      = trim($_POST['last_name'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $phone          = trim($_POST['phone'] ?? '');
    $department_id  = (int)($_POST['department_id'] ?? 0);
    $hire_date      = $_POST['hire_date'] ?? '';
    $status         = $_POST['status'] ?? 'active';

    // --- XỬ LÝ LƯƠNG ĐẶC BIỆT ---
    // Loại bỏ dấu chấm (.) và phẩy (,) để tránh lỗi format số
    $raw_salary = str_replace(['.', ','], '', $_POST['salary'] ?? '0');
    $salary     = (float)$raw_salary; 
    // -----------------------------

    // 5. Kiểm tra dữ liệu (Validation)
    if (empty($first_name) || empty($last_name) || empty($email) || empty($hire_date) || $department_id <= 0) {
        $error = "Vui lòng điền đầy đủ thông tin bắt buộc (Họ tên, Email, Phòng ban, Ngày vào làm).";
    } elseif ($salary < 0) {
        // Kiểm tra số âm
        $error = "Lương không được phép là số âm!";
    } else {
        try {
            // 6. Cập nhật vào Database
            $stmt = db()->prepare("
                UPDATE employees 
                SET first_name = ?, last_name = ?, email = ?, phone = ?, department_id = ?, hire_date = ?, salary = ?, status = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$first_name, $last_name, $email, $phone, $department_id, $hire_date, $salary, $status, $id]);
            
            // Cập nhật lại biến $emp để hiển thị dữ liệu mới ngay trên form mà không cần F5
            $emp['first_name'] = $first_name;
            $emp['last_name']  = $last_name;
            $emp['email']      = $email;
            $emp['phone']      = $phone;
            $emp['department_id'] = $department_id;
            $emp['hire_date']  = $hire_date;
            $emp['salary']     = $salary;
            $emp['status']     = $status;

            $success = "Cập nhật nhân viên thành công!";
        } catch (Exception $e) {
            $error = "Lỗi hệ thống: " . $e->getMessage();
        }
    }
}
?>

<div class="p-6 max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Sửa thông tin nhân viên: <?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?></h1>

    <?php if ($success): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded flex justify-between items-center">
        <span><?= htmlspecialchars($success) ?></span>
        <a href="read.php" class="underline font-bold text-sm">Quay lại danh sách</a>
    </div>
    <?php endif; ?>

    <?php if ($error): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" class="bg-white p-8 rounded-xl border border-gray-200 shadow-sm space-y-6">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">Họ <span class="text-red-500">*</span></label>
                <input type="text" name="first_name" value="<?= htmlspecialchars($emp['first_name']) ?>" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Tên <span class="text-red-500">*</span></label>
                <input type="text" name="last_name" value="<?= htmlspecialchars($emp['last_name']) ?>" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="<?= htmlspecialchars($emp['email']) ?>" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($emp['phone']) ?>"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="department_id" class="block text-sm font-medium text-gray-700 mb-1">Phòng ban <span class="text-red-500">*</span></label>
                <select name="department_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">-- Chọn phòng ban --</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept['id'] ?>" <?= $dept['id'] == $emp['department_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dept['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="hire_date" class="block text-sm font-medium text-gray-700 mb-1">Ngày vào làm <span class="text-red-500">*</span></label>
                <input type="date" name="hire_date" value="<?= htmlspecialchars($emp['hire_date']) ?>" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="salary" class="block text-sm font-medium text-gray-700 mb-1">Mức lương (VNĐ)</label>
                <input type="number" 
                       name="salary" 
                       min="0"
                       step="any"
                       value="<?= isset($emp['salary']) ? (float)$emp['salary'] : 0 ?>"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500"
                       placeholder="Nhập số tiền (VD: 10000000)">
                <p class="text-xs text-gray-500 mt-1">Nhập số dương, không giới hạn độ lớn.</p>
            </div>
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
                <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="active" <?= $emp['status'] == 'active' ? 'selected' : '' ?>>Đang làm việc</option>
                    <option value="inactive" <?= $emp['status'] == 'inactive' ? 'selected' : '' ?>>Nghỉ phép/Tạm nghỉ</option>
                    <option value="resigned" <?= $emp['status'] == 'resigned' ? 'selected' : '' ?>>Đã nghỉ việc</option>
                </select>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
            <a href="read.php" class="px-5 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 text-gray-700 font-medium">Hủy</a>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg shadow-md transition font-medium">
                <i class="fa-solid fa-save mr-2"></i> Cập nhật
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>