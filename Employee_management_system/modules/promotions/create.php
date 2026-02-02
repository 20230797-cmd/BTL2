<?php
// modules/promotions/create.php
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';
require_once __DIR__ . '/../../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../pages/login.php");
    exit;
}

// Lấy danh sách nhân viên để chọn
try {
    $stmt = db()->query("SELECT id, CONCAT(first_name, ' ', last_name) AS full_name FROM employees ORDER BY last_name, first_name ASC");
    $employees = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Lỗi tải danh sách nhân viên: " . $e->getMessage();
}

$success = '';
$error = $error ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id   = (int)($_POST['employee_id'] ?? 0);
    $old_position  = trim($_POST['old_position'] ?? '');
    $new_position  = trim($_POST['new_position'] ?? '');
    $promotion_date = $_POST['promotion_date'] ?? '';
    $reason        = trim($_POST['reason'] ?? '');

    if ($employee_id <= 0 || empty($old_position) || empty($new_position) || empty($promotion_date)) {
        $error = "Vui lòng điền đầy đủ thông tin bắt buộc.";
    } else {
        try {
            $stmt = db()->prepare("
                INSERT INTO promotions (employee_id, old_position, new_position, promotion_date, reason, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$employee_id, $old_position, $new_position, $promotion_date, $reason]);
            $success = "Thêm bản ghi thăng chức thành công!";
        } catch (Exception $e) {
            $error = "Lỗi: " . $e->getMessage();
        }
    }
}
?>

<div class="p-6 max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Thêm bản ghi thăng chức</h1>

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
        <div>
            <label for="employee_id" class="block text-sm font-medium text-gray-700 mb-1">Nhân viên <span class="text-red-500">*</span></label>
            <select name="employee_id" id="employee_id" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Chọn nhân viên</option>
                <?php foreach ($employees as $emp): ?>
                <option value="<?= $emp['id'] ?>"><?= htmlspecialchars($emp['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="old_position" class="block text-sm font-medium text-gray-700 mb-1">Chức vụ cũ <span class="text-red-500">*</span></label>
                <input type="text" name="old_position" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label for="new_position" class="block text-sm font-medium text-gray-700 mb-1">Chức vụ mới <span class="text-red-500">*</span></label>
                <input type="text" name="new_position" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
            </div>
        </div>

        <div>
            <label for="promotion_date" class="block text-sm font-medium text-gray-700 mb-1">Ngày thăng chức <span class="text-red-500">*</span></label>
            <input type="date" name="promotion_date" required
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
        </div>

        <div>
            <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">Lý do</label>
            <textarea name="reason" rows="4"
                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500"></textarea>
        </div>

        <div class="flex justify-end gap-3">
            <a href="read.php" class="px-5 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50">Hủy</a>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg shadow-md transition">
                Thêm thăng chức
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>