<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$start_date = $_POST['start_date'] ?? date('Y-m-01');
$end_date = $_POST['end_date'] ?? date('Y-m-d');

// 1. جلب المبيعات والربح (حسب منتجات وقراءات)
$sql = "
    SELECT 
        SUM(r.sales_amount * pr.selling_price) AS total_sales,
        SUM(r.sales_amount * (pr.selling_price - pr.purchase_price)) AS total_profit
    FROM readings r
    JOIN pump_arms pa ON r.arm_id = pa.id
    JOIN pumps p ON pa.pump_id = p.id
    JOIN products pr ON p.product_id = pr.id
    WHERE r.reading_date BETWEEN ? AND ?
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$start_date, $end_date]);
$salesData = $stmt->fetch(PDO::FETCH_ASSOC);

$total_sales = $salesData['total_sales'] ?? 0;
$total_profit = $salesData['total_profit'] ?? 0;

// 2. المصاريف
$stmt = $pdo->prepare("SELECT SUM(amount) FROM expenses WHERE expense_date BETWEEN ? AND ?");
$stmt->execute([$start_date, $end_date]);
$total_expenses = $stmt->fetchColumn() ?? 0;

// 3. النضوح
$stmt = $pdo->prepare("SELECT SUM(value) FROM leakages WHERE leakage_date BETWEEN ? AND ?");
$stmt->execute([$start_date, $end_date]);
$total_leakages = $stmt->fetchColumn() ?? 0;

// 4. حساب الربح الصافي
$net_profit = $total_profit - ($total_expenses + $total_leakages);

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['distribute'])) {
    if ($net_profit <= 0) {
        $message = "لا يوجد ربح صافي لتوزيعه.";
    } else {
        // توزيع الأرباح (كود التوزيع كما ناقشنا سابقاً)
        // ...
        $message = "تم توزيع الأرباح على الشركاء بنجاح.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8" />
<title>تقرير الأرباح والخسائر</title>
<link rel="stylesheet" href="style.css" />
<style>
    table { border-collapse: collapse; width: 100%; max-width: 700px; margin: auto; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
    thead { background-color: #f5f5f5; }
    .alert { background-color: #d4edda; color: #155724; padding: 10px; margin: 10px auto; max-width: 700px; border-radius: 5px; }
    form { max-width: 700px; margin: 20px auto; text-align: center; }
    button { padding: 10px 20px; }
</style>
</head>
<body>
    <header>
        <h3>تقرير الأرباح والخسائر</h3>
        <?php include 'header.php'; ?>
    </header>

<main>
    <h2 style="text-align:center;">تقرير الأرباح والخسائر</h2>

    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post">
        <label>من: <input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>"></label>
        <label>إلى: <input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>"></label>
        <button type="submit" name="filter">عرض</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>البند</th>
                <th>المبيعات (د.ع)</th>
                <th>الربح (د.ع)</th>
                <th>المصاريف (د.ع)</th>
                <th>النضوج (د.ع)</th>
                <th>الربح الصافي (د.ع)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>الفترة من <?= htmlspecialchars($start_date) ?> إلى <?= htmlspecialchars($end_date) ?></td>
                <td><?= number_format($total_sales, 0) ?></td>
                <td><?= number_format($total_profit, 0) ?></td>
                <td><?= number_format($total_expenses, 0) ?></td>
                <td><?= number_format($total_leakages, 0) ?></td>
                <td><?= number_format($net_profit, 0) ?></td>
            </tr>
        </tbody>
    </table>

    <?php if ($net_profit > 0): ?>
        <form method="post" onsubmit="return confirm('هل تريد تأكيد توزيع الأرباح على الشركاء؟');" style="margin-top: 20px; text-align: center;">
            <input type="hidden" name="start_date" value="<?= htmlspecialchars($start_date) ?>">
            <input type="hidden" name="end_date" value="<?= htmlspecialchars($end_date) ?>">
            <button type="submit" name="distribute">توزيع الأرباح على الشركاء</button>
        </form>
    <?php endif; ?>

</main>
</body>
</html>
