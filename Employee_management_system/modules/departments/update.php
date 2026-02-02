<?php
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';
// modules/departments/update.php
require_once __DIR__ . '/../../includes/header.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: read.php");
    exit;
}

$id = (int)$_GET['id'];

try {
    $stmt = db()->prepare("SELECT * FROM departments WHERE id = ?");
    $stmt->execute([$id]);
    $dept = $stmt->fetch();

    if (!$dept) {
        header("Location: read.php");
        exit;
    }
} catch (Exception $e) {
    $error = "Không tìm thấy phòng ban.";
}

$success = '';
$error = $error ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($name)) {
        $error = "Tên phòng ban không được để trống.";
    } else {
        try {
            $stmt = db()->prepare("UPDATE departments SET name = ?, description = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$name, $description, $id]);
            $success = "Cập nhật thành công!";
        } catch (Exception $e) {
            $error = "Lỗi: " . $e->getMessage();
        }
    }
}
?>

<div class="p-6 max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Sửa phòng ban: <?= htmlspecialchars($dept['name']) ?></h1>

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
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Tên phòng ban <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($dept['name']) ?>" required
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 outline-none">
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Mô tả</label>
            <textarea name="description" id="description" rows="4"
                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 outline-none"><?= htmlspecialchars($dept['description'] ?? '') ?></textarea>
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