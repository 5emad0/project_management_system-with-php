<?php
/**
 * نظام إدارة المشاريع
 * Project Management System
 */

session_start();

// تضمين ملفات الإعداد
require_once 'config/database.php';
require_once 'models/User.php';
require_once 'models/Project.php';
require_once 'models/Task.php';

// إنشاء قاعدة البيانات إذا لم تكن موجودة
$database = new Database();
$database->initializeDatabase();
$db = $database->getConnection();

// التوجيه البسيط
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// التحقق من تسجيل الدخول
$isLoggedIn = isset($_SESSION['user_id']);
$currentUser = null;

if ($isLoggedIn) {
    $userModel = new User($db);
    $currentUser = $userModel->getUserById($_SESSION['user_id']);
}

// الصفحات التي لا تحتاج تسجيل دخول
$publicPages = ['login', 'register'];

if (!$isLoggedIn && !in_array($page, $publicPages)) {
    $page = 'login';
}

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة المشاريع</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="public/css/style.css" rel="stylesheet">
</head>
<body>
    <?php if ($isLoggedIn): ?>
    <!-- شريط التنقل -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="?page=dashboard">
                <i class="fas fa-project-diagram"></i> نظام إدارة المشاريع
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="?page=dashboard">
                            <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?page=projects">
                            <i class="fas fa-folder"></i> المشاريع
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?page=tasks">
                            <i class="fas fa-tasks"></i> المهام
                        </a>
                    </li>
                    <?php if ($currentUser && $currentUser['role'] == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="?page=users">
                            <i class="fas fa-users"></i> المستخدمون
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($currentUser['username']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=profile">الملف الشخصي</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="?page=logout">تسجيل الخروج</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php endif; ?>

    <!-- المحتوى الرئيسي -->
    <div class="container mt-4">
        <?php
        // تضمين الصفحة المطلوبة
        $viewFile = "views/{$page}.php";
        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            include 'views/404.php';
        }
        ?>
    </div>

    <!-- تذييل الصفحة -->
    <footer class="bg-light text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2024 نظام إدارة المشاريع. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="public/js/app.js"></script>
</body>
</html>

