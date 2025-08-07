<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// استلام التواريخ مع تعيين قيم افتراضية
$start_date = $_POST['start_date'] ?? date('Y-m-01');
$end_date = $_POST['end_date'] ?? date('Y-m-d');

// 0. جلب الرصيد الافتتاحي من جدول initial_cash (حسب تاريخ البداية)
// باختيار آخر رصيد افتتاحي بتاريخ أقل أو يساوي بداية الفترة
$sql_initial = "SELECT amount FROM initial_cash WHERE DATE(created_at) <= ? ORDER BY created_at DESC LIMIT 1";
$stmt = $pdo->prepare($sql_initial);
$stmt->execute([$start_date]);
$initial_cash = $stmt->fetchColumn() ?? 0;



// 1. إجمالي المبيعات
$sql_sales = "
    SELECT 
        SUM(r.sales_amount * pr.selling_price) AS total_sales
    FROM readings r
    JOIN pump_arms pa ON r.arm_id = pa.id
    JOIN pumps p ON pa.pump_id = p.id
    JOIN products pr ON p.product_id = pr.id
    WHERE r.reading_date BETWEEN ? AND ?
";
$stmt = $pdo->prepare($sql_sales);
$stmt->execute([$start_date, $end_date]);
$total_sales = $stmt->fetchColumn() ?? 0;

// 2. إجمالي المصروفات
$sql_expenses = "
    SELECT SUM(amount) FROM expenses
    WHERE expense_date BETWEEN ? AND ?
";
$stmt = $pdo->prepare($sql_expenses);
$stmt->execute([$start_date, $end_date]);
$total_expenses = $stmt->fetchColumn() ?? 0;

// 3. إجمالي المشتريات
$sql_purchases = "
    SELECT SUM(total_price) FROM purchases
    WHERE purchase_date BETWEEN ? AND ?
";
$stmt = $pdo->prepare($sql_purchases);
$stmt->execute([$start_date, $end_date]);
$total_purchases = $stmt->fetchColumn() ?? 0;

// 4. الإيرادات الخارجية
// 4. الإيرادات الخارجية من جدول revenues
$sql_external = "
    SELECT SUM(amount) FROM revenues
    WHERE date BETWEEN ? AND ?
";
$stmt = $pdo->prepare($sql_external);
$stmt->execute([$start_date, $end_date]);
$total_external = $stmt->fetchColumn() ?? 0;


// 5. حساب الرصيد الكلي
$total_balance = $initial_cash + $total_sales + $total_external - ($total_expenses + $total_purchases);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>تقرير الصندوق</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
<header class="d-flex justify-content-between align-items-center">
    <h3>تقرير الصندوق</h3>
    <?php include 'header.php'; ?>
</header>

<main>
    <form method="post" style="margin-bottom: 20px;">
        <label for="start_date">من: <input type="date" id="start_date" name="start_date" value="<?= htmlspecialchars($start_date) ?>" required> </label>
        <label for="end_date">إلى: <input type="date" id="end_date" name="end_date" value="<?= htmlspecialchars($end_date) ?>" required> </label>
        <button type="submit">عرض</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>الوصف</th>
                <th>المبلغ (د.ع)</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>الرصيد الافتتاحي</td><td><?= number_format($initial_cash, 0) ?></td></tr>
            <tr><td>إجمالي المبيعات</td><td><?= number_format($total_sales, 0) ?></td></tr>
            <tr><td>إجمالي الإيرادات الخارجية</td><td><?= number_format($total_external, 0) ?></td></tr>
            <tr><td>إجمالي المصروفات</td><td><?= number_format($total_expenses, 0) ?></td></tr>
            <tr><td>إجمالي المشتريات</td><td><?= number_format($total_purchases, 0) ?></td></tr>
        </tbody>
        <tfoot>
            <tr>
                <th>الرصيد الكلي</th>
                <th><?= number_format($total_balance, 0) ?></th>
            </tr>
        </tfoot>
    </table>
</main>
</body>
</html>
