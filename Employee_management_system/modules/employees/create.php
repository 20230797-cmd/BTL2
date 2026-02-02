<?php
// modules/employees/create.php
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';
require_once __DIR__ . '/../../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../pages/login.php");
    exit;
}

// Lấy danh sách phòng ban để chọn
try {
    $stmt = db()->query("SELECT id, name FROM departments ORDER BY name ASC");
    $departments = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Lỗi tải phòng ban: " . $e->getMessage();
}

$success = '';
$error = $error ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name   = trim($_POST['first_name'] ?? '');
    $last_name    = trim($_POST['last_name'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $phone        = trim($_POST['phone'] ?? '');
    $department_id = (int)($_POST['department_id'] ?? 0);
    $hire_date    = $_POST['hire_date'] ?? '';
    $salary       = floatval($_POST['salary'] ?? 0);
    $status       = $_POST['status'] ?? 'active';

    if (empty($first_name) || empty($last_name) || empty($email) || empty($hire_date) || $department_id <= 0) {
        $error = "Vui lòng điền đầy đủ thông tin bắt buộc.";
    } else {
        try {
            $stmt = db()->prepare("
                INSERT INTO employees (first_name, last_name, email, phone, department_id, hire_date, salary, status, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$first_name, $last_name, $email, $phone, $department_id, $hire_date, $salary, $status]);
            $success = "Thêm nhân viên thành công!";
        } catch (Exception $e) {
            $error = "Lỗi: " . $e->getMessage();
        }
    }
}
?>

<div class="p-6 max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Thêm nhân viên mới</h1>

    <?php if ($success): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
        <?= htmlspecialchars($success) ?>
        <a href="read.php" class="underline ml-2">Quay lại danh sách</a>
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
                <input type="text" name="first_name" id="first_name" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Tên <span class="text-red-500">*</span></label>
                <input type="text" name="last_name" id="last_name" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
            </div>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
            <input type="email" name="email" id="email" required
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
            <input type="text" name="phone" id="phone"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
        </div>

        <div>
            <label for="department_id" class="block text-sm font-medium text-gray-700 mb-1">Phòng ban <span class="text-red-500">*</span></label>
            <select name="department_id" id="department_id" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Chọn phòng ban</option>
                <?php foreach ($departments as $dept): ?>
                <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="hire_date" class="block text-sm font-medium text-gray-700 mb-1">Ngày vào làm <span class="text-red-500">*</span></label>
                <input type="date" name="hire_date" id="hire_date" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label for="salary" class="block text-sm font-medium text-gray-700 mb-1">Lương (VNĐ)</label>
                <input type="number" name="salary" id="salary" min="0" step="100000"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
            </div>
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
            <select name="status" id="status"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                <option value="active" selected>Hoạt động</option>
                <option value="inactive">Tạm nghỉ</option>
                <option value="terminated">Đã nghỉ việc</option>
            </select>
        </div>

        <div class="flex justify-end gap-3">
            <a href="read.php" class="px-5 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50">Hủy</a>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg shadow-md transition">
                Thêm nhân viên
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>