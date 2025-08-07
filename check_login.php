<?php
session_start();
require 'db.php';

// عرض POST data للتأكد من استقبال القيم
// مفيد مؤقتًا، بعدها تحذفه
// var_dump($_POST);
// exit;

$username = trim($_POST['username']);
$password = trim($_POST['password']);


if (empty($username) || empty($password)) {
    header("Location: login.php?error=1");
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    // طباعة بيانات المستخدم مؤقتًا لفحص
    // var_dump($user);
    // exit;

    if (!$user) {
        //المستخدم غير موجود
        header("Location: login.php?error=1");
        exit;
    }

    if (password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        // كلمة المرور خاطئة
        header("Location: login.php?error=1");
        exit;
    }
} catch (PDOException $e) {
    exit("خطأ في قاعدة البيانات: " . $e->getMessage());
}
