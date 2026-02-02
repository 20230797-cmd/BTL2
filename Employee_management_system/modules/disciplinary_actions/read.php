<?php
// modules/disciplinary_actions/read.php
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';
require_once __DIR__ . '/../../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../pages/login.php");
    exit;
}

// Lấy danh sách kỷ luật + tên nhân viên
try {
    $stmt = db()->query("
        SELECT da.id, da.employee_id, da.action_type, da.action_date, da.description, da.penalty,
               CONCAT(e.first_name, ' ', e.last_name) AS employee_name
        FROM disciplinary_actions da
        LEFT JOIN employees e ON da.employee_id = e.id
        ORDER BY da.action_date DESC
    ");
    $disciplinary = $stmt->fetchAll();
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
        <h1 class="text-2xl font-bold text-gray-900">Danh sách Kỷ luật</h1>
        <a href="create.php" 
           class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg shadow-md flex items-center gap-2 transition">
            <i class="fa-solid fa-exclamation-triangle"></i> Thêm kỷ luật
        </a>
    </div>

    <?php if (isset($error)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <?php if (empty($disciplinary)): ?>
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded text-center text-gray-700">
        Chưa có bản ghi kỷ luật nào. Hãy thêm mới!
    </div>
    <?php else: ?>
    <div class="overflow-x-auto bg-white rounded-xl border border-gray-200 shadow-sm">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nhân viên</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Loại kỷ luật</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ngày kỷ luật</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mô tả</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hình phạt</th>
                    <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Hành động</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($disciplinary as $disc): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                        <?= htmlspecialchars($disc['employee_name']) ?>
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                            <?= $disc['action_type'] === 'warning' ? 'bg-yellow-100 text-yellow-800' : 
                                ($disc['action_type'] === 'suspension' ? 'bg-orange-100 text-orange-800' : 
                                ($disc['action_type'] === 'demotion' ? 'bg-red-100 text-red-800' : 'bg-red-200 text-red-900')) ?>">
                            <?= ucfirst($disc['action_type']) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($disc['action_date']) ?></td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($disc['description']) ?></td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($disc['penalty'] ?? 'Không có') ?></td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <a href="update.php?id=<?= $disc['id'] ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">
                            <i class="fa-solid fa-edit"></i> Sửa
                        </a>
                        <a href="delete.php?id=<?= $disc['id'] ?>" 
                           onclick="return confirm('Bạn có chắc muốn xóa bản ghi kỷ luật này?');"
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