<?php
session_start();

// إذا كان المستخدم مسجل دخول، يوجهه للوحة التحكم
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// إذا ما مسجل دخول، يوجهه لصفحة تسجيل الدخول
header("Location: login.php");
exit();
