<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$success = '';
$error = '';

// إضافة شريك جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_partner'])) {
    $name = trim($_POST['name']);
    $share_percent = floatval($_POST['share_percent']);

    if ($name === '' || $share_percent <= 0 || $share_percent > 100) {
        $error = "يرجى إدخال اسم الشريك ونسبة صحيحة (بين 0 و 100).";
    } else {
        $stmt = $pdo->prepare("INSERT INTO partners (name, share_percent) VALUES (?, ?)");
        $stmt->execute([$name, $share_percent]);
        $success = "تمت إضافة الشريك بنجاح.";
    }
}

// حذف شريك
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM partners WHERE id = ?");
    $stmt->execute([$id]);
    $success = "تم حذف الشريك.";
}

// جلب قائمة الشركاء
$stmt = $pdo->query("SELECT * FROM partners ORDER BY id");
$partners = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الشركاء</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h3>إدارة الشركاء</h3>
        <?php include 'header.php'; ?>
    </header>

<main>
    <h2>إدارة الشركاء</h2>

    <?php if ($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- نموذج إضافة شريك -->
    <form method="post" style="margin-bottom: 20px;">
        <input type="hidden" name="add_partner" value="1">
        <label>اسم الشريك:
            <input type="text" name="name" required>
        </label>
        <label>النسبة (%):
            <input type="number" name="share_percent" step="0.01" min="0.01" max="100" required>
        </label>
        <button type="submit">إضافة شريك</button>
    </form>

    <!-- جدول عرض الشركاء -->
    <table>
        <thead>
            <tr>
                <th>الرقم</th>
                <th>اسم الشريك</th>
                <th>النسبة (%)</th>
                <th>إجراء</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($partners as $partner): ?>
            <tr>
                <td><?= $partner['id'] ?></td>
                <td><?= htmlspecialchars($partner['name']) ?></td>
                <td><?= number_format($partner['share_percent'], 2) ?></td>
                <td>
                    <a href="?delete=<?= $partner['id'] ?>" onclick="return confirm('هل أنت متأكد من حذف الشريك؟');">حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($partners) === 0): ?>
                <tr><td colspan="4" style="text-align:center;">لا يوجد شركاء مسجلين.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

</body>
</html>
