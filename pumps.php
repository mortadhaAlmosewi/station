<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// جلب المنتجات لعرضها في قائمة الاختيار
$stmt = $pdo->query("SELECT id, name FROM products ORDER BY name");
$products = $stmt->fetchAll();

// جلب المضخات لعرضها في الجدول
$stmt = $pdo->query("
    SELECT pumps.id AS pump_id, pumps.name AS pump_name, products.name AS product_name
    FROM pumps
    JOIN products ON pumps.product_id = products.id
    ORDER BY products.name, pumps.name
");
$pumps = $stmt->fetchAll();

// إضافة مضخة جديدة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['name'])) {
    $product_id = $_POST['product_id'];
    $name = trim($_POST['name']);

    if ($name !== '') {
        $stmt = $pdo->prepare("INSERT INTO pumps (product_id, name) VALUES (?, ?)");
        $stmt->execute([$product_id, $name]);
        header("Location: pumps.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>إدارة المضخات</title>
    <link rel="stylesheet" href="style.css" />

</head>
<body>
<header class="d-flex justify-content-between align-items-center">
    <h3>ادارة المضخات</h3>
    <?php include 'header.php'; ?>
</header>
<main>
    <h2>إضافة مضخة جديدة</h2>
    <form method="post" action="">
        <label for="name">اسم المضخة</label>
        <input type="text" id="name" name="name" placeholder="مثال: المضخة 1" required>

        <label for="product_id">اختر المنتج</label>
        <select id="product_id" name="product_id" required>
            <option value="">-- اختر المنتج --</option>
            <?php foreach ($products as $product): ?>
                <option value="<?=htmlspecialchars($product['id'])?>">
                    <?=htmlspecialchars($product['name'])?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="submit" value="إضافة">
    </form>

    <h2>قائمة المضخات</h2>
    <table>
        <thead>
            <tr>
                <th>المنتج</th>
                <th>اسم المضخة</th>
                <th>حذف</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($pumps): ?>
                <?php foreach ($pumps as $pump): ?>
                    <tr>
                        <td><?=htmlspecialchars($pump['product_name'])?></td>
                        <td><?=htmlspecialchars($pump['pump_name'])?></td>
                        <td>
                            <a class="delete-link" href="delete_pump.php?id=<?= $pump['pump_id'] ?>" onclick="return confirm('هل تريد حذف هذه المضخة؟')">🗑️ حذف</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3">لا توجد مضخات مسجلة.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

</body>
</html>
