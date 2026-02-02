<?php
// modules/users/create.php
require_once 'C:/xampp/htdocs/Employee_management_system/core/database.php';
require_once __DIR__ . '/../../includes/header.php';

// Chỉ Admin mới được vào trang này
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../pages/dashboard.php");
    exit;
}

$error = '';
$success = '';

// Xử lý khi bấm nút "Tạo tài khoản"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = $_POST['employee_id'] ?? '';
    $password    = $_POST['password'] ?? '';
    $role        = $_POST['role'] ?? 'employee';

    if (empty($employee_id) || empty($password)) {
        $error = "Vui lòng chọn nhân viên và nhập mật khẩu.";
    } else {
        try {
            // Lấy email của nhân viên dựa trên ID đã chọn
            $stmt = db()->prepare("SELECT email, first_name, last_name FROM employees WHERE id = ?");
            $stmt->execute([$employee_id]);
            $emp = $stmt->fetch();

            if ($emp) {
                $username = $emp['email']; // Username chính là Email
                $full_name = $emp['first_name'] . ' ' . $emp['last_name'];
                
                // Mã hóa mật khẩu
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Chèn vào bảng users
                $sql = "INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, ?)";
                $stmtInsert = db()->prepare($sql);
                $stmtInsert->execute([$username, $hashed_password, $full_name, $role]);

                $success = "Đã cấp tài khoản thành công cho nhân viên: <b>$full_name</b> ($username)";
            } else {
                $error = "Không tìm thấy thông tin nhân viên.";
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Lỗi trùng lặp username
                $error = "Nhân viên này đã có tài khoản rồi!";
            } else {
                $error = "Lỗi hệ thống: " . $e->getMessage();
            }
        }
    }
}

// Lấy danh sách nhân viên CHƯA có tài khoản user
// Logic: Lấy tất cả nhân viên có email KHÔNG nằm trong bảng users
$sql_available_employees = "
    SELECT id, first_name, last_name, email 
    FROM employees 
    WHERE email NOT IN (SELECT username FROM users)
    AND email IS NOT NULL 
    AND email != ''
    ORDER BY first_name ASC
";
$employees = db()->query($sql_available_employees)->fetchAll();
?>

<div class="p-6 max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Cấp tài khoản cho Nhân viên</h1>
        <a href="read.php" class="text-gray-600 hover:text-gray-900">
            <i class="fa-solid fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
            <?= $success ?>
            <p class="mt-2 text-sm"><a href="read.php" class="underline font-bold">Xem danh sách người dùng</a></p>
        </div>
    <?php endif; ?>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <form method="POST" action="">
            
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Chọn nhân viên để cấp quyền</label>
                <?php if (empty($employees)): ?>
                    <div class="p-3 bg-gray-100 text-gray-500 rounded border border-gray-300 text-sm">
                        Tất cả nhân viên (có email) đều đã có tài khoản, hoặc danh sách nhân viên đang trống.
                        <a href="../employees/create.php" class="text-blue-600 hover:underline">Thêm nhân viên mới</a>
                    </div>
                <?php else: ?>
                    <select name="employee_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border" required>
                        <option value="">-- Chọn nhân viên --</option>
                        <?php foreach ($employees as $emp): ?>
                            <option value="<?= $emp['id'] ?>">
                                <?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?> (<?= $emp['email'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">* Tài khoản đăng nhập (username) sẽ là Email của nhân viên.</p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Mật khẩu đăng nhập</label>
                <input type="password" name="password" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border" required placeholder="Nhập mật khẩu cho nhân viên">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Vai trò (Role)</label>
                <select name="role" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border">
                    <option value="employee">Nhân viên (Chỉ xem & Chấm công)</option>
                    <option value="admin">Quản trị viên (Toàn quyền)</option>
                </select>
            </div>

            <button type="submit" 
                    <?= empty($employees) ? 'disabled' : '' ?>
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-lg shadow transition <?= empty($employees) ? 'opacity-50 cursor-not-allowed' : '' ?>">
                <i class="fa-solid fa-user-plus mr-2"></i> Tạo tài khoản
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>