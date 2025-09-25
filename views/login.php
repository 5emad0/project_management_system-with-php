<?php
// معالجة تسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $user = new User($db);
    
    if ($user->login($email, $password)) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['username'] = $user->username;
        $_SESSION['role'] = $user->role;
        
        header("Location: ?page=dashboard");
        exit();
    } else {
        $error = "البريد الإلكتروني أو كلمة المرور غير صحيحة";
    }
}
?>

<div class="login-container">
    <div class="login-card">
        <div class="card">
            <div class="card-body p-5">
                <div class="login-header">
                    <i class="fas fa-project-diagram fa-3x text-primary mb-3"></i>
                    <h2>نظام إدارة المشاريع</h2>
                    <p>مرحباً بك، يرجى تسجيل الدخول للمتابعة</p>
                </div>

                <?php if (isset($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> البريد الإلكتروني
                        </label>
                        <input type="email" class="form-control" id="email" name="email" required 
                               placeholder="أدخل بريدك الإلكتروني">
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock"></i> كلمة المرور
                        </label>
                        <input type="password" class="form-control" id="password" name="password" required 
                               placeholder="أدخل كلمة المرور">
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted">ليس لديك حساب؟ 
                        <a href="?page=register" class="text-primary text-decoration-none">إنشاء حساب جديد</a>
                    </p>
                </div>

                <div class="mt-4 p-3 bg-light rounded">
                    <h6 class="text-center mb-2">حسابات تجريبية:</h6>
                    <small class="text-muted d-block">
                        <strong>المدير:</strong> admin@example.com / password<br>
                        <strong>عضو:</strong> john@example.com / password
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}
</style>

