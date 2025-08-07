<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// استلام تواريخ الفلترة
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

// جلب قائمة الشركاء (للفلترة والعرض)
$stmt = $pdo->query("SELECT id, name FROM partners ORDER BY name");
$partners = $stmt->fetchAll(PDO::FETCH_ASSOC);

// اختياري: فلترة حسب شريك معين
$partner_id = $_GET['partner_id'] ?? '';

// بناء شرط WHERE حسب الفلترة
$whereClauses = [];
$params = [];

$whereClauses[] = "payment_date BETWEEN ? AND ?";
$params[] = $start_date;
$params[] = $end_date;

if ($partner_id !== '' && is_numeric($partner_id)) {
    $whereClauses[] = "partner_id = ?";
    $params[] = $partner_id;
}

$whereSql = implode(" AND ", $whereClauses);

// جلب دفعات الأرباح مع اسم الشريك
$sql = "
    SELECT pp.id, pp.partner_id, pp.amount, pp.payment_date, pp.notes, p.name as partner_name
    FROM partner_payouts pp
    JOIN partners p ON pp.partner_id = p.id
    WHERE $whereSql
    ORDER BY pp.payment_date DESC, pp.id DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$payouts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>دفعات أرباح الشركاء</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
<header>
        <h3>دفعات أرباح الشركاء</h3>
            <?php include 'header.php'; ?>
        </header>

<main>
    <h2>دفعات أرباح الشركاء</h2>

    <form method="get" style="margin-bottom: 20px;">
        <label>من: <input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>"></label>
        <label>إلى: <input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>"></label>
        <label>الشريك:
            <select name="partner_id">
                <option value="">كل الشركاء</option>
                <?php foreach ($partners as $partner): ?>
                    <option value="<?= $partner['id'] ?>" <?= $partner_id == $partner['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($partner['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">عرض</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>اسم الشريك</th>
                <th>المبلغ (د.ع)</th>
                <th>ملاحظات</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($payouts) === 0): ?>
                <tr><td colspan="4" style="text-align:center;">لا توجد دفعات في الفترة المحددة.</td></tr>
            <?php else: ?>
                <?php foreach ($payouts as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['payment_date']) ?></td>
                        <td><?= htmlspecialchars($row['partner_name']) ?></td>
                        <td><?= number_format($row['amount'], 0) ?></td>
                        <td><?= htmlspecialchars($row['notes']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</main>

</body>
</html>
