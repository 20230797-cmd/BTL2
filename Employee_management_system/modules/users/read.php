<?php
// modules/users/read.php
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';
require_once __DIR__ . '/../../includes/header.php';

// 1. KIỂM TRA QUYỀN TRUY CẬP
// Nếu chưa đăng nhập -> về trang login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../pages/login.php");
    exit;
}

// Nếu đã đăng nhập nhưng KHÔNG PHẢI ADMIN -> chặn lại
if ($_SESSION['role'] !== 'admin') {
    echo '<div class="p-6 max-w-7xl mx-auto">';
    echo '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded" role="alert">';
    echo '<p class="font-bold">Truy cập bị từ chối!</p>';
    echo '<p>Bạn không có quyền truy cập vào trang quản lý người dùng.</p>';
    echo '</div>';
    echo '</div>';
    require_once __DIR__ . '/../../includes/footer.php';
    exit;
}

// 2. LẤY DANH SÁCH USER TỪ DATABASE
try {
    $stmt = db()->query("SELECT * FROM users ORDER BY id DESC");
    $users = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Lỗi tải dữ liệu: " . $e->getMessage();
}

// 3. HIỂN THỊ THÔNG BÁO (nếu có từ trang create/delete)
if (isset($_SESSION['success'])) {
    echo '<div class="p-6 max-w-7xl mx-auto pb-0">';
    echo '<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">';
    echo htmlspecialchars($_SESSION['success']);
    echo '</div></div>';
    unset($_SESSION['success']);
}
?>

<div class="p-6 max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Quản lý Tài khoản (Users)</h1>
            <p class="text-sm text-gray-500">Danh sách các tài khoản đăng nhập hệ thống</p>
        </div>
        
        <a href="create.php" 
           class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg shadow-md flex items-center gap-2 transition">
            <i class="fa-solid fa-user-plus"></i> Cấp tài khoản mới
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Họ và Tên</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username / Email</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vai trò</th>
                    <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Hành động</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($users as $user): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                        #<?= $user['id'] ?>
                    </td>
                    
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold mr-3">
                                <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                            </div>
                            <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($user['full_name']) ?></div>
                        </div>
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        <?= htmlspecialchars($user['username']) ?>
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if ($user['role'] === 'admin'): ?>
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                Quản trị viên
                            </span>
                        <?php else: ?>
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                Nhân viên
                            </span>
                        <?php endif; ?>
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <?php if ($user['id'] == $_SESSION['user_id']): ?>
                            <span class="text-gray-400 italic">Đang đăng nhập</span>
                        <?php else: ?>
                            <a href="delete.php?id=<?= $user['id'] ?>" 
                               onclick="return confirm('Bạn có chắc muốn xóa tài khoản <?= $user['username'] ?>? Hành động này không thể hoàn tác!');"
                               class="text-red-600 hover:text-red-900 transition">
                                <i class="fa-solid fa-trash"></i> Xóa
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if (empty($users)): ?>
            <div class="p-6 text-center text-gray-500">
                Chưa có tài khoản nào trong hệ thống.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>