<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// جلب بيانات المنتجات (الاسم والكمية)
$stmt = $pdo->query("SELECT id, name, quantity, purchase_price FROM products ORDER BY id");
$products = $stmt->fetchAll();
$total_quantity = 0;
$total_value = 0;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>تقرير كميات المنتجات</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>

<header class="d-flex justify-content-between align-items-center">
    <h3>تقرير كميات المنتجات</h3>
    <?php include 'header.php'; ?>
</header>

<main>
    <table>
        <thead>
            <tr>
                <th>اسم المنتج</th>
                <th>الكمية المتبقية (لتر)</th>
                <th>سعر الشراء</th>
                <th>القيمة</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($products): 
                ?>
                <?php foreach ($products as $product): 
                    $value = $product['quantity'] * $product['purchase_price'];
                    $total_quantity += $product['quantity'];
                    $total_value += $value;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= number_format($product['quantity'], 2) ?></td>
                        <td><?= number_format($product['purchase_price']) ?></td>
                        <td><?= number_format($value) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="2">لا توجد منتجات مسجلة.</td></tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <th>المجموع</th>
                <th><?= number_format($total_quantity) ?> لتر </th>
                <th></th>
                <th><?= number_format($total_value) ?> دينار</th>
            </tr>
        </tfoot>
    </table>
</main>

</body>
</html>
