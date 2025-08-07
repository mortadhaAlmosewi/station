<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// إضافة تبويب
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name = trim($_POST['name']);
    if ($name !== '') {
        $stmt = $pdo->prepare("INSERT INTO revenue_categories (name) VALUES (?)");
        $stmt->execute([$name]);
        $success = "تمت إضافة التبويب بنجاح.";
    }
}

// حذف تبويب
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM revenue_categories WHERE id = ?");
    $stmt->execute([$id]);
    $success = "تم حذف التبويب بنجاح.";
}

// جلب التبويبات
$stmt = $pdo->query("SELECT * FROM revenue_categories ORDER BY name");
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة تبويبات الإيرادات</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="d-flex justify-content-between align-items-center">
    <h3>إدارة تبويبات الإيرادات الخارجية</h3>
    <?php include 'header.php'; ?>
</header>

<div class="container">
    <?php if (isset($success)): ?>
        <div class="alert alert-success text-center"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" class="mb-4">
        <label>اسم التبويب:
            <input type="text" name="name" required>
        </label>
        <button type="submit">➕ إضافة</button>
    </form>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>الاسم</th>
                <th>حذف</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?= htmlspecialchars($cat['name']) ?></td>
                <td>
                    <a href="?delete=<?= $cat['id'] ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">🗑 حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
