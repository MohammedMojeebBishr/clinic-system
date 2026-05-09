<?php
require_once 'config/config.php';
require_once 'config/Database.php';
require_once 'config/helpers.php';
require_once 'models/User.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = 'يرجى إدخال اسم المستخدم وكلمة المرور';
    } else {
        $userModel = new User();
        $user = $userModel->login($username, $password);

        if ($user) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->full_name;
            redirect('dashboard.php');
        } else {
            $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - نظام إدارة العيادة</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Cairo', sans-serif; 
            background: url('assets/images/login-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(13, 110, 253, 0.4);
            z-index: 1;
        }
        .login-container { 
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 450px; 
            padding: 20px;
        }
        .card { 
            border: none; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.2); 
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .card-header { 
            background: #0d6efd; 
            color: white; 
            border: none;
            text-align: center; 
            padding: 30px; 
        }
        .card-header i { font-size: 3rem; margin-bottom: 10px; }
        .btn-primary { 
            background: #0d6efd; 
            border: none; 
            padding: 12px; 
            border-radius: 10px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-primary:hover { background: #0b5ed7; transform: translateY(-2px); }
        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #dee2e6;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
    </style>
</head>
<body>
    <div class="login-overlay"></div>
    <div class="login-container">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-hospital"></i>
                <h3 class="fw-bold mb-0">نظام إدارة العيادة</h3>
                <p class="mb-0 opacity-75">سجل دخولك لإدارة عيادتك</p>
            </div>
            <div class="card-body p-4 p-md-5">
                <?php if ($error): ?>
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div><?php echo $error; ?></div>
                    </div>
                <?php endif; ?>
                <form action="login.php" method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-bold">اسم المستخدم</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" class="form-control border-start-0" placeholder="أدخل اسم المستخدم" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">كلمة المرور</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control border-start-0" placeholder="أدخل كلمة المرور" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 shadow-sm">
                        تسجيل الدخول <i class="bi bi-box-arrow-in-left ms-2"></i>
                    </button>
                </form>
            </div>
            <div class="card-footer bg-light text-center py-3 border-0">
                <small class="text-muted">جميع الحقوق محفوظة &copy; <?php echo date('Y'); ?></small>
            </div>
        </div>
    </div>
</body>
</html>
