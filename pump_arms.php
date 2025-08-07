<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// جلب جميع الأذرع مع أسماء المضخات والمنتجات
$stmt = $pdo->query("
    SELECT pump_arms.id AS arm_id, pump_arms.name AS arm_name, pumps.name AS pump_name, products.name AS product_name
    FROM pump_arms
    JOIN pumps ON pump_arms.pump_id = pumps.id
    JOIN products ON pumps.product_id = products.id
    ORDER BY products.name, pumps.name, pump_arms.name
");
$pump_arms = $stmt->fetchAll();

// جلب المضخات لاستخدامها في القائمة المنسدلة عند إضافة ذراع
$stmt = $pdo->query("
    SELECT pumps.id, pumps.name, products.name AS product_name
    FROM pumps
    JOIN products ON pumps.product_id = products.id
    ORDER BY products.name, pumps.name
");
$pumps = $stmt->fetchAll();

// معالجة إضافة ذراع جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pump_id'], $_POST['name'])) {
    $pump_id = $_POST['pump_id'];
    $name = trim($_POST['name']);

    if ($name !== '') {
        $stmt = $pdo->prepare("INSERT INTO pump_arms (pump_id, name) VALUES (?, ?)");
        $stmt->execute([$pump_id, $name]);
        header("Location: pump_arms.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>إدارة الأذرع</title>
    <link rel="stylesheet" href="style.css" />

</head>
<body>
<header class="d-flex justify-content-between align-items-center">
    <h3>ادارة الاذرع</h3>
    <?php include 'header.php'; ?>
</header>


<main>
    <h2>إضافة ذراع جديد</h2>
    <form method="post" action="">
        <label for="name">اسم الذراع</label>
        <input type="text" id="name" name="name" placeholder="مثال: الذراع 1" required>

        <label for="pump_id">اختر المضخة</label>
        <select id="pump_id" name="pump_id" required>
            <option value="">-- اختر المضخة --</option>
            <?php foreach ($pumps as $pump): ?>
                <option value="<?=htmlspecialchars($pump['id'])?>">
                    <?=htmlspecialchars($pump['name'] . " (" . $pump['product_name'] . ")")?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="submit" value="إضافة">
    </form>

    <h2>قائمة الأذرع</h2>
    <table>
        <thead>
            <tr>
                <th>المنتج</th>
                <th>المضخة</th>
                <th>اسم الذراع</th>
                <th>حذف</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($pump_arms): ?>
                <?php foreach ($pump_arms as $arm): ?>
                    <tr>
                        <td><?=htmlspecialchars($arm['product_name'])?></td>
                        <td><?=htmlspecialchars($arm['pump_name'])?></td>
                        <td><?=htmlspecialchars($arm['arm_name'])?></td>
                        <td>
                            <a class="delete-link" href="delete_pump_arm.php?id=<?= $arm['arm_id'] ?>" onclick="return confirm('هل تريد حذف هذا الذراع؟')">🗑️ حذف</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4">لا توجد أذرع مسجلة.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

</body>
</html>
