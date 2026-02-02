<?php
// modules/departments/read.php

// Đường dẫn đúng: lên 3 cấp từ departments → modules → gốc → core
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';

require_once __DIR__ . '/../../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../pages/login.php");
    exit;
}

try {
    $stmt = db()->query("
        SELECT d.id, d.name, d.description, 
               COUNT(e.id) AS employee_count
        FROM departments d
        LEFT JOIN employees e ON d.id = e.department_id
        GROUP BY d.id
        ORDER BY d.name ASC
    ");
    $departments = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Lỗi khi tải dữ liệu: " . $e->getMessage();
}
?>

<div class="p-6">
   <?php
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
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Danh sách Phòng ban</h1>
        <a href="create.php" 
           class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg shadow-md flex items-center gap-2 transition">
            <i class="fa-solid fa-plus"></i> Thêm phòng ban
        </a>
    </div>

    <?php if (isset($error)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <?php if (empty($departments)): ?>
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded text-center text-gray-700">
        Chưa có phòng ban nào. Hãy thêm mới!
    </div>
    <?php else: ?>
    <div class="overflow-x-auto bg-white rounded-xl border border-gray-200 shadow-sm">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tên phòng ban</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mô tả</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Số nhân viên</th>
                    <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Hành động</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($departments as $dept): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                        <?= htmlspecialchars($dept['name']) ?>
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        <?= htmlspecialchars($dept['description'] ?? 'Không có mô tả') ?>
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        <?= number_format($dept['employee_count']) ?>
                    </td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <a href="update.php?id=<?= $dept['id'] ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">
                            <i class="fa-solid fa-edit"></i> Sửa
                        </a>
                        <a href="delete.php?id=<?= $dept['id'] ?>" 
                           onclick="return confirm('Bạn có chắc muốn xóa phòng ban <?= addslashes(htmlspecialchars($dept['name'])) ?>?');"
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