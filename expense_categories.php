<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// جلب جميع التصنيفات
$stmt = $pdo->query("SELECT * FROM expense_categories ORDER BY name");
$categories = $stmt->fetchAll();

// إضافة تصنيف جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name = trim($_POST['name']);
    if ($name !== '') {
        $stmt = $pdo->prepare("INSERT INTO expense_categories (name) VALUES (?)");
        $stmt->execute([$name]);
        header("Location: expense_categories.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>إدارة تبويبات المصاريف</title>
    <link rel="stylesheet" href="style.css" />

</head>
<body>


<header class="d-flex justify-content-between align-items-center">
    <h3>إدارة تبويبات المصاريف</h3>
    <?php include 'header.php'; ?>
</header>

<main>
    <h2>إضافة تبويب جديد</h2>
    <form method="post" action="">
        <input type="text" name="name" placeholder="مثال: صيانة، كهرباء..." required />
        <input type="submit" value="إضافة" />
    </form>

    <h2>قائمة التبويبات</h2>
    <table>
        <thead>
            <tr>
                <th>الاسم</th>
                <th>حذف</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($categories): ?>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?= htmlspecialchars($cat['name']) ?></td>
                        <td>
                            <a class="delete-link" href="delete_expense_category.php?id=<?= $cat['id'] ?>" onclick="return confirm('هل تريد حذف هذا التبويب؟')">🗑️ حذف</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="2">لا توجد تبويبات حالياً.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

</body>
</html>
