<?php
// modules/employees/read.php
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';
require_once __DIR__ . '/../../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../pages/login.php");
    exit;
}

// Lấy danh sách nhân viên + tên phòng ban
try {
    $stmt = db()->query("
        SELECT e.id, e.first_name, e.last_name, e.email, e.phone, e.hire_date, e.salary, e.status,
               d.name AS department_name
        FROM employees e
        LEFT JOIN departments d ON e.department_id = d.id
        ORDER BY e.last_name, e.first_name ASC
    ");
    $employees = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Lỗi khi tải dữ liệu: " . $e->getMessage();
}

// --- [CODE MỚI] Bắt đầu tính toán lương Max/Min ---
$maxSalary = 0;
$minSalary = 0;

if (!empty($employees)) {
    // Lấy cột 'salary' ra thành một mảng riêng
    $salaries = array_column($employees, 'salary');
    
    // Tìm giá trị lớn nhất và nhỏ nhất
    $maxSalary = max($salaries);
    $minSalary = min($salaries);
}
// --- [KẾT THÚC] ---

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
        <h1 class="text-2xl font-bold text-gray-900">Danh sách Nhân viên</h1>
        <a href="create.php" 
           class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg shadow-md flex items-center gap-2 transition">
            <i class="fa-solid fa-user-plus"></i> Thêm nhân viên
        </a>
    </div>

    <?php if (isset($error)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($employees)): ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Lương cao nhất</p>
                <p class="text-2xl font-bold text-emerald-600"><?= number_format($maxSalary) ?> VNĐ</p>
            </div>
            <div class="p-3 bg-emerald-100 rounded-full text-emerald-600">
                <i class="fa-solid fa-arrow-trend-up text-xl"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Lương thấp nhất</p>
                <p class="text-2xl font-bold text-rose-600"><?= number_format($minSalary) ?> VNĐ</p>
            </div>
            <div class="p-3 bg-rose-100 rounded-full text-rose-600">
                <i class="fa-solid fa-arrow-trend-down text-xl"></i>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <?php if (empty($employees)): ?>
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded text-center text-gray-700">
        Chưa có nhân viên nào. Hãy thêm mới!
    </div>
    <?php else: ?>
    <div class="overflow-x-auto bg-white rounded-xl border border-gray-200 shadow-sm">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Họ tên</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SĐT</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phòng ban</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ngày vào</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lương</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                    <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Hành động</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($employees as $emp): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                        <?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?>
                    </td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($emp['email']) ?></td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($emp['phone'] ?? '—') ?></td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($emp['department_name'] ?? 'Chưa có phòng ban') ?></td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($emp['hire_date'] ?? '—') ?></td>
                    
                    <td class="px-6 py-4 text-gray-600">
                        <?php if ($emp['salary'] == $maxSalary): ?>
                            <span class="text-emerald-600 font-bold" title="Cao nhất"><?= number_format($emp['salary']) ?> VNĐ</span>
                        <?php elseif ($emp['salary'] == $minSalary): ?>
                            <span class="text-rose-600 font-bold" title="Thấp nhất"><?= number_format($emp['salary']) ?> VNĐ</span>
                        <?php else: ?>
                            <?= number_format($emp['salary'] ?? 0) ?> VNĐ
                        <?php endif; ?>
                    </td>

                    <td class="px-6 py-4">
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                            <?= $emp['status'] === 'active' ? 'bg-green-100 text-green-800' : 
                                ($emp['status'] === 'inactive' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') ?>">
                            <?= ucfirst($emp['status']) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <a href="update.php?id=<?= $emp['id'] ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">
                            <i class="fa-solid fa-edit"></i> Sửa
                        </a>
                        <a href="delete.php?id=<?= $emp['id'] ?>" 
                           onclick="return confirm('Bạn có chắc muốn xóa nhân viên <?= addslashes(htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name'])) ?>?');"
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