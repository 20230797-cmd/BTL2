<?php
// modules/promotions/read.php
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';
require_once __DIR__ . '/../../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../pages/login.php");
    exit;
}

// Lấy danh sách thăng chức + tên nhân viên
try {
    $stmt = db()->query("
        SELECT p.id, p.employee_id, p.old_position, p.new_position, p.promotion_date, p.reason,
               CONCAT(e.first_name, ' ', e.last_name) AS employee_name
        FROM promotions p
        LEFT JOIN employees e ON p.employee_id = e.id
        ORDER BY p.promotion_date DESC
    ");
    $promotions = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Lỗi khi tải dữ liệu: " . $e->getMessage();
}

// Hiển thị thông báo từ session
if (isset($_SESSION['success'])) {
    echo '<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">';
    echo htmlspecialchars($_SESSION['success']);
    echo '</div>';
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    echo '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">';
    echo htmlspecialchars($_SESSION['error']);
    echo '</div>';
    unset($_SESSION['error']);
}
?>

<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Danh sách Thăng chức</h1>
        <a href="create.php" 
           class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg shadow-md flex items-center gap-2 transition">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Thêm thăng chức
        </a>
    </div>

    <?php if (isset($error)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <?php if (empty($promotions)): ?>
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded text-center text-gray-700">
        Chưa có bản ghi thăng chức nào. Hãy thêm mới!
    </div>
    <?php else: ?>
    <div class="overflow-x-auto bg-white rounded-xl border border-gray-200 shadow-sm">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nhân viên</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Chức vụ cũ</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Chức vụ mới</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ngày thăng chức</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lý do</th>
                    <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Hành động</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($promotions as $prom): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                        <?= htmlspecialchars($prom['employee_name']) ?>
                    </td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($prom['old_position']) ?></td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($prom['new_position']) ?></td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($prom['promotion_date']) ?></td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($prom['reason'] ?? 'Không có lý do') ?></td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <a href="update.php?id=<?= $prom['id'] ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">
                            <i class="fa-solid fa-edit"></i> Sửa
                        </a>
                        <a href="delete.php?id=<?= $prom['id'] ?>" 
                           onclick="return confirm('Bạn có chắc muốn xóa bản ghi thăng chức này?');"
                           class="text-red-600 hover:text-red-900">
                            <i class="fa-solid fa-trash"></i> Xóa
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>