<?php
// pages/dashboard.php

require_once __DIR__ . '/../core/database.php';
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$is_admin = ($_SESSION['role'] === 'admin');

try {
    $stmt = db()->query("SELECT COUNT(*) AS total FROM employees");
    $total_employees = $stmt->fetch()['total'];

    $stmt = db()->query("SELECT COUNT(*) AS active FROM employees WHERE status = 'active'");
    $active_employees = $stmt->fetch()['active'];

    $stmt = db()->query("SELECT COUNT(*) AS depts FROM departments");
    $total_depts = $stmt->fetch()['depts'];

    $stmt = db()->prepare("SELECT COUNT(*) AS new FROM employees WHERE hire_date >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)");
    $stmt->execute();
    $new_this_month = $stmt->fetch()['new'];

    $progress_avg = 68;
} catch (Exception $e) {
    $error_msg = "Lỗi dữ liệu: " . $e->getMessage();
}
?>

<div class="p-6">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Bảng điều khiển</h1>
            <p class="text-gray-600 mt-1">Tổng quan hệ thống quản lý nhân sự</p>
        </div>
        <?php if ($is_admin): ?>
        <div class="flex gap-3">
            <a href="../modules/employees/create.php" 
               class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-5 py-2.5 rounded-lg shadow-md flex items-center gap-2 transition-all duration-300">
                <i class="fa-solid fa-user-plus"></i> Thêm nhân viên
            </a>
            <a href="../modules/departments/create.php" 
               class="bg-gradient-to-r from-gray-100 to-gray-200 hover:from-gray-200 hover:to-gray-300 border border-gray-300 px-5 py-2.5 rounded-lg flex items-center gap-2 transition-all duration-300 shadow-sm">
                <i class="fa-solid fa-building-user"></i> Thêm phòng ban
            </a>
        </div>
        <?php endif; ?>
    </div>

    <?php if (isset($error_msg)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <?= htmlspecialchars($error_msg) ?>
    </div>
    <?php endif; ?>

    <!-- 4 Cards thống kê -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-gradient-to-br from-emerald-50 via-white to-teal-50 p-6 rounded-2xl border border-emerald-100/50 shadow-md hover:shadow-xl hover:scale-[1.02] transition-all duration-300">
            <p class="text-sm text-emerald-700 font-medium mb-1">Tổng nhân viên</p>
            <p class="text-3xl font-bold text-emerald-800"><?= number_format($total_employees ?? 0) ?></p>
            <p class="text-sm mt-3 text-emerald-600 flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-up text-xs"></i> <?= $new_this_month ?? 0 ?> mới tháng này
            </p>
        </div>

        <div class="bg-gradient-to-br from-blue-50 via-white to-indigo-50 p-6 rounded-2xl border border-blue-100/50 shadow-md hover:shadow-xl hover:scale-[1.02] transition-all duration-300">
            <p class="text-sm text-blue-700 font-medium mb-1">Nhân viên hoạt động</p>
            <p class="text-3xl font-bold text-blue-800"><?= number_format($active_employees ?? 0) ?></p>
            <p class="text-sm mt-3 text-blue-600">Trạng thái tốt</p>
        </div>

        <div class="bg-gradient-to-br from-amber-50 via-white to-orange-50 p-6 rounded-2xl border border-amber-100/50 shadow-md hover:shadow-xl hover:scale-[1.02] transition-all duration-300">
            <p class="text-sm text-amber-700 font-medium mb-1">Phòng ban</p>
            <p class="text-3xl font-bold text-amber-800"><?= number_format($total_depts ?? 0) ?></p>
            <p class="text-sm mt-3 text-amber-600">Đang vận hành</p>
        </div>

        <div class="bg-gradient-to-br from-purple-50 via-white to-pink-50 p-6 rounded-2xl border border-purple-100/50 shadow-md hover:shadow-xl hover:scale-[1.02] transition-all duration-300">
            <p class="text-sm text-purple-700 font-medium mb-1">Tiến độ TB</p>
            <p class="text-3xl font-bold text-purple-800"><?= $progress_avg ?? '—' ?>%</p>
            <p class="text-sm mt-3 text-purple-600">Hiệu suất hệ thống</p>
        </div>
    </div>

    <!-- Phần dưới giống ảnh -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Cột trái -->
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-800 mb-5">Tiến độ theo ngày</h2>
                <div class="flex gap-3 justify-between">
                    <?php
                    $days = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];
                    $percents = [50, 75, 90, 75, 25, 50, 30];
                    foreach ($days as $i => $day):
                        $percent = $percents[$i];
                        $bg = ($percent >= 80) ? 'from-emerald-500 to-teal-500' : (($percent >= 50) ? 'from-emerald-400 to-emerald-600' : 'from-gray-400 to-gray-500');
                    ?>
                    <div class="flex-1 flex flex-col items-center">
                        <div class="w-full h-28 bg-gradient-to-t <?= $bg ?> rounded-xl relative overflow-hidden shadow-inner">
                            <div class="absolute inset-x-0 bottom-2 text-center text-white text-xs font-bold drop-shadow-md">
                                <?= $day ?> <?= $percent ?>%
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
                <div class="flex justify-between items-center mb-5">
                    <h2 class="text-lg font-semibold text-gray-800">Đội ngũ</h2>
                    <a href="#" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium flex items-center gap-1">
                        <i class="fa-solid fa-plus"></i> Thêm thành viên
                    </a>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-xl">
                        <div class="w-12 h-12 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center font-bold text-lg">AD</div>
                        <div>
                            <p class="font-medium text-gray-900">Alexandra Deff</p>
                            <p class="text-sm text-gray-600">Đang xử lý kho lưu trữ dự án</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cột phải -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-gradient-to-br from-emerald-50 to-teal-50 p-6 rounded-2xl border border-emerald-100 shadow-sm">
                <h2 class="text-lg font-semibold text-emerald-800 mb-4">Nhắc nhở</h2>
                <div class="bg-white/70 backdrop-blur-sm p-4 rounded-xl border border-emerald-200/50">
                    <p class="font-medium text-emerald-900">Họp với Ban Giám đốc</p>
                    <p class="text-sm text-emerald-700 mt-1">14:00 - 16:00</p>
                    <button class="mt-4 w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white py-2.5 rounded-lg font-medium transition">
                        Bắt đầu họp
                    </button>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm text-center">
                <h2 class="text-lg font-semibold text-gray-800 mb-5">Tiến độ dự án</h2>
                <div class="relative w-48 h-48 mx-auto">
                    <svg class="w-full h-full" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="42" fill="none" stroke="#e5e7eb" stroke-width="12"/>
                        <defs>
                            <linearGradient id="progressGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#10b981"/>
                                <stop offset="100%" stop-color="#059669"/>
                            </linearGradient>
                        </defs>
                        <circle cx="50" cy="50" r="42" fill="none" stroke="url(#progressGrad)" stroke-width="12"
                                stroke-dasharray="263.89" 
                                stroke-dashoffset="<?= 263.89 * (1 - ($active_employees / max(1, $total_employees))) ?>"
                                stroke-linecap="round" transform="rotate(-90 50 50)"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-4xl font-bold text-gray-800"><?= round(($active_employees / max(1, $total_employees)) * 100) ?>%</span>
                        <span class="text-sm text-gray-600 mt-1">Hoàn thành</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>