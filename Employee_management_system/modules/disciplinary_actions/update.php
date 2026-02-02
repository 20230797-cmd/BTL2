<?php
// modules/disciplinary_actions/update.php
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';
require_once __DIR__ . '/../../includes/header.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: read.php");
    exit;
}

$id = (int)$_GET['id'];

try {
    $stmt = db()->prepare("SELECT * FROM disciplinary_actions WHERE id = ?");
    $stmt->execute([$id]);
    $disc = $stmt->fetch();

    if (!$disc) {
        header("Location: read.php");
        exit;
    }

    // Lấy danh sách nhân viên
    $stmt = db()->query("SELECT id, CONCAT(first_name, ' ', last_name) AS full_name FROM employees ORDER BY last_name, first_name ASC");
    $employees = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Không tìm thấy bản ghi.";
}

$success = '';
$error = $error ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id   = (int)($_POST['employee_id'] ?? 0);
    $action_type   = $_POST['action_type'] ?? '';
    $action_date   = $_POST['action_date'] ?? '';
    $description   = trim($_POST['description'] ?? '');
    $penalty       = trim($_POST['penalty'] ?? '');

    if ($employee_id <= 0 || empty($action_type) || empty($action_date) || empty($description)) {
        $error = "Vui lòng điền đầy đủ thông tin bắt buộc.";
    } else {
        try {
            $stmt = db()->prepare("
                UPDATE disciplinary_actions 
                SET employee_id = ?, action_type = ?, action_date = ?, description = ?, penalty = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$employee_id, $action_type, $action_date, $description, $penalty, $id]);
            $success = "Cập nhật kỷ luật thành công!";
        } catch (Exception $e) {
            $error = "Lỗi: " . $e->getMessage();
        }
    }
}
?>

<div class="p-6 max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Sửa kỷ luật</h1>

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
            <select name="employee_id" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                <?php foreach ($employees as $emp): ?>
                <option value="<?= $emp['id'] ?>" <?= $emp['id'] == $disc['employee_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($emp['full_name']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="action_type" class="block text-sm font-medium text-gray-700 mb-1">Loại kỷ luật <span class="text-red-500">*</span></label>
            <select name="action_type" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                <option value="warning" <?= $disc['action_type'] === 'warning' ? 'selected' : '' ?>>Cảnh cáo</option>
                <option value="suspension" <?= $disc['action_type'] === 'suspension' ? 'selected' : '' ?>>Đình chỉ công việc</option>
                <option value="demotion" <?= $disc['action_type'] === 'demotion' ? 'selected' : '' ?>>Giáng chức</option>
                <option value="termination" <?= $disc['action_type'] === 'termination' ? 'selected' : '' ?>>Sa thải</option>
            </select>
        </div>

        <div>
            <label for="action_date" class="block text-sm font-medium text-gray-700 mb-1">Ngày kỷ luật <span class="text-red-500">*</span></label>
            <input type="date" name="action_date" value="<?= htmlspecialchars($disc['action_date']) ?>" required
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Mô tả chi tiết <span class="text-red-500">*</span></label>
            <textarea name="description" rows="4" required
                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500"><?= htmlspecialchars($disc['description']) ?></textarea>
        </div>

        <div>
            <label for="penalty" class="block text-sm font-medium text-gray-700 mb-1">Hình phạt cụ thể</label>
            <textarea name="penalty" rows="2"
                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500"><?= htmlspecialchars($disc['penalty'] ?? '') ?></textarea>
        </div>

        <div class="flex justify-end gap-3">
            <a href="read.php" class="px-5 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50">Hủy</a>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg shadow-md transition">
                Cập nhật
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>