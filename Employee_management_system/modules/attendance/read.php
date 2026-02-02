<?php
// modules/attendance/read.php
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';
require_once __DIR__ . '/../../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../pages/login.php");
    exit;
}

$is_admin = ($_SESSION['role'] === 'admin');
$current_email = $_SESSION['username']; // Giả sử username là email

// 1. Lấy thông tin nhân viên hiện tại (để hiện nút check-in)
$stmt = db()->prepare("SELECT id, first_name, last_name FROM employees WHERE email = ? LIMIT 1");
$stmt->execute([$current_email]);
$current_emp = $stmt->fetch();

// 2. Kiểm tra trạng thái hôm nay của nhân viên này
$today_status = null; // null, 'checked_in', 'checked_out'
if ($current_emp) {
    $stmt = db()->prepare("SELECT * FROM attendance WHERE employee_id = ? AND work_date = CURDATE()");
    $stmt->execute([$current_emp['id']]);
    $today_record = $stmt->fetch();

    if ($today_record) {
        if ($today_record['check_out_time']) {
            $today_status = 'checked_out';
        } else {
            $today_status = 'checked_in';
        }
    }
}

// 3. Lấy danh sách lịch sử chấm công
// Nếu là Admin: Lấy hết. Nếu là Employee: Chỉ lấy của mình.
try {
    $sql = "SELECT a.*, e.first_name, e.last_name, e.department_id, d.name as dept_name
            FROM attendance a
            JOIN employees e ON a.employee_id = e.id
            LEFT JOIN departments d ON e.department_id = d.id ";
    
    if (!$is_admin && $current_emp) {
        $sql .= " WHERE a.employee_id = " . $current_emp['id'];
    }
    
    $sql .= " ORDER BY a.work_date DESC, a.check_in_time DESC LIMIT 50";
    
    $attendance_list = db()->query($sql)->fetchAll();

} catch (Exception $e) {
    $error = "Lỗi tải dữ liệu: " . $e->getMessage();
}
?>

<div class="p-6 max-w-7xl mx-auto">
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4 border-l-4 border-green-500">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4 border-l-4 border-red-500">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if ($current_emp): ?>
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 mb-8 flex flex-col md:flex-row items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Xin chào, <?= htmlspecialchars($current_emp['first_name']) ?>!</h2>
            <p class="text-gray-500">Hôm nay là: <span class="font-medium text-gray-700"><?= date('d/m/Y') ?></span></p>
        </div>
        
        <div class="mt-4 md:mt-0">
            <form action="action.php" method="POST">
                <?php if ($today_status === null): ?>
                    <button type="submit" name="action" value="check_in" 
                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3 rounded-lg font-bold shadow-lg transition transform hover:scale-105">
                        <i class="fa-solid fa-right-to-bracket mr-2"></i> CHECK IN
                    </button>
                <?php elseif ($today_status === 'checked_in'): ?>
                    <div class="flex items-center gap-4">
                        <span class="text-emerald-600 font-medium bg-emerald-50 px-3 py-1 rounded">
                            Đã vào lúc: <?= date('H:i', strtotime($today_record['check_in_time'])) ?>
                        </span>
                        <button type="submit" name="action" value="check_out" 
                                class="bg-rose-600 hover:bg-rose-700 text-white px-8 py-3 rounded-lg font-bold shadow-lg transition transform hover:scale-105">
                            <i class="fa-solid fa-right-from-bracket mr-2"></i> CHECK OUT
                        </button>
                    </div>
                <?php else: ?>
                    <div class="text-center">
                        <span class="block text-gray-500 text-sm">Hôm nay bạn đã hoàn thành công việc.</span>
                        <span class="text-blue-600 font-bold text-lg">
                            <i class="fa-solid fa-check-circle"></i> Đã chấm công xong
                        </span>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
    <?php elseif (!$is_admin): ?>
        <div class="bg-yellow-50 text-yellow-700 p-4 rounded mb-6">
            Tài khoản này chưa được liên kết với hồ sơ Nhân viên nào. Vui lòng liên hệ Admin.
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
            <h3 class="font-bold text-gray-700">Lịch sử Chấm công <?= $is_admin ? '(Toàn bộ)' : '(Cá nhân)' ?></h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nhân viên</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ngày</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Giờ vào</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Giờ ra</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phòng ban</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($attendance_list)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">Chưa có dữ liệu chấm công.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($attendance_list as $row): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                <?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                <?= date('d/m/Y', strtotime($row['work_date'])) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-emerald-600 font-medium">
                                <?= $row['check_in_time'] ? date('H:i:s', strtotime($row['check_in_time'])) : '--' ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-rose-600 font-medium">
                                <?= $row['check_out_time'] ? date('H:i:s', strtotime($row['check_out_time'])) : '--' ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                <?= htmlspecialchars($row['dept_name'] ?? '-') ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if ($row['check_out_time']): ?>
                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Hoàn thành</span>
                                <?php else: ?>
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Đang làm việc</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>