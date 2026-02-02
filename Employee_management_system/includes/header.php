<?php
define('BASE_URL', '/Employee_management_system/');
// includes/header.php
session_start();

$is_logged_in = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
$user_role    = $is_logged_in ? $_SESSION['role'] : null;
$is_admin     = $is_logged_in && $user_role === 'admin';

// Tên hiển thị + initials cho avatar
$display_name = $_SESSION['username'] ?? 'John Doe';
$initials     = strtoupper(substr($display_name, 0, 1)) . (strlen($display_name) > 1 ? strtoupper(substr($display_name, -1, 1)) : '');

$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản lý Nhân sự</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-gray-50 min-h-screen">

    <header class="bg-white border-b shadow-sm sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center justify-between h-14">
                <div class="flex items-center gap-4">
                    <div class="text-xl font-bold text-gray-800">EMS</div>
                </div>

                <?php if ($is_logged_in): ?>
                <nav class="flex items-center gap-1 md:gap-2 lg:gap-4 text-sm font-medium">
                    <a href="<?= BASE_URL ?>pages/dashboard.php" 
                       class="px-3 py-2 rounded-md <?= $current_page === 'dashboard.php' ? 'bg-gray-100 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                        Trang Chủ
                    </a>
                    <a href="<?= BASE_URL ?>modules/employees/read.php" 
                       class="px-3 py-2 rounded-md <?= strpos($_SERVER['REQUEST_URI'], 'employees') !== false ? 'bg-gray-100 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                        Nhân Viên
                    </a>
                    <a href="<?= BASE_URL ?>modules/departments/read.php" 
                       class="px-3 py-2 rounded-md <?= strpos($_SERVER['REQUEST_URI'], 'departments') !== false ? 'bg-gray-100 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                        Phòng Ban
                    </a>
                    
                    <a href="<?= BASE_URL ?>modules/attendance/read.php" 
                       class="px-3 py-2 rounded-md <?= strpos($_SERVER['REQUEST_URI'], 'attendance') !== false ? 'bg-gray-100 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                        Chấm công
                    </a>
                    <?php if ($is_admin): ?>
                    <a href="<?= BASE_URL ?>modules/users/read.php" 
                       class="px-3 py-2 rounded-md <?= strpos($_SERVER['REQUEST_URI'], 'users') !== false ? 'bg-gray-100 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                        Người Dùng
                    </a>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>modules/promotions/read.php" 
                       class="px-3 py-2 rounded-md <?= strpos($_SERVER['REQUEST_URI'], 'promotions') !== false ? 'bg-gray-100 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                        Thăng chức
                    </a>
                    <a href="<?= BASE_URL ?>modules/disciplinary_actions/read.php" 
                       class="px-3 py-2 rounded-md <?= strpos($_SERVER['REQUEST_URI'], 'disciplinary') !== false ? 'bg-gray-100 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                        Kỷ Luật
                    </a>
                </nav>

                <div class="flex items-center gap-4">
                    <span class="text-sm font-medium text-gray-700 hidden sm:block"><?= htmlspecialchars($display_name) ?></span>
                    
                    <div class="w-8 h-8 bg-gray-200 text-gray-700 rounded-full flex items-center justify-center font-medium text-sm border border-gray-300">
                        <?= $initials ?>
                    </div>

                    <a href="<?= BASE_URL ?>pages/logout.php" 
                       class="flex items-center gap-2 px-3 py-1.5 rounded-md text-red-600 hover:text-red-700 hover:bg-red-50 transition font-medium text-sm">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Logout
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="">