<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// تحديد التواريخ
$start_date = $_POST['start_date'] ?? date('Y-m-01');
$end_date = $_POST['end_date'] ?? date('Y-m-d');

// جلب البيانات مع حساب الربح
$sql = "
    SELECT 
        r.reading_date,
        pr.name AS product_name,
        a.name AS arm_name,
        r.sales_amount AS quantity,
        pr.purchase_price,
        pr.selling_price,
        (r.sales_amount * pr.selling_price) AS total,
        (r.sales_amount * (pr.selling_price - pr.purchase_price)) AS profit
    FROM readings r
    JOIN pump_arms a ON r.arm_id = a.id
    JOIN pumps p ON a.pump_id = p.id
    JOIN products pr ON p.product_id = pr.id
    WHERE r.reading_date BETWEEN ? AND ?
    ORDER BY r.reading_date DESC
";


$stmt = $pdo->prepare($sql);
$stmt->execute([$start_date, $end_date]);
$readings = $stmt->fetchAll();

$total_sum = 0;
$total_profit = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>تقرير المبيعات مع الأرباح</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="d-flex justify-content-between align-items-center">
    <h3>تقرير المبيعات مع الأرباح</h3>
    <?php include 'header.php'; ?>
</header>
<div class="container">
    <h2>تقرير المبيعات مع الأرباح</h2>

    
<main>
    <form method="post" class="form-inline" style="margin-bottom: 20px;">
        <label for="start_date">من: <input type="date" id="start_date" name="start_date" value="<?= $start_date ?>"> </label>
        
        <label for="end_date">إلى: <input type="date" id="end_date" name="end_date" value="<?= $end_date ?>"> </label>
        
        <button type="submit">عرض</button>
    </form>
</main>

    <table>
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>المنتج</th>
                <th>الذراع</th>
                <th>الكمية (لتر)</th>
                <th>سعر الشراء (د.ع)</th>
                <th>سعر المبيع (د.ع)</th>
                <th>الإجمالي (د.ع)</th>
                <th>الربح (د.ع)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($readings as $row): 
                $total_sum += $row['total'];
                $total_profit += $row['profit'];
            ?>
            <tr>
                <td><?= htmlspecialchars($row['reading_date']) ?></td>
                <td><?= htmlspecialchars($row['product_name']) ?></td>
                <td><?= htmlspecialchars($row['arm_name']) ?></td>
                <td><?= number_format($row['quantity'], 2) ?></td>
                <td><?= number_format($row['purchase_price'], 0) ?></td>
                <td><?= number_format($row['selling_price'], 0) ?></td>
                <td><?= number_format($row['total'], 0) ?></td>
                <td><?= number_format($row['profit'], 0) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6">المجموع الكلي</th>
                <th><?= number_format($total_sum, 0) ?> د.ع</th>
                <th><?= number_format($total_profit, 0) ?> د.ع</th>
            </tr>
        </tfoot>
    </table>
</div>
</body>
</html>

        
