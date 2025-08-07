<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول - محطة الوقود</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- مهم للجوال -->
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

    <header class="login-header">
        <h1>نظام إدارة محطة الوقود</h1>
    </header>

    <div class="login-form-container">
        <form method="post" action="check_login.php" class="login-form">
            <h2>تسجيل الدخول</h2>

            <input type="text" name="username" placeholder="اسم المستخدم" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <input type="submit" value="دخول">

            <?php if (isset($_GET['error'])): ?>
                <div class="message error">بيانات الدخول غير صحيحة!</div>
            <?php endif; ?>
        </form>
            </div>

    <footer class="login-footer">
        &copy; 2025 جميع الحقوق محفوظة - محطة الوقود
    </footer>

</body>
</html>
