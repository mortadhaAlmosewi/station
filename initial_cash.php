<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// جلب الرصيد الافتتاحي الحالي إن وجد
$stmt = $pdo->query("SELECT * FROM initial_cash LIMIT 1");
$initial = $stmt->fetch(PDO::FETCH_ASSOC);

// عند إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = floatval($_POST['amount']);

    if ($initial) {
        // تعديل الرصيد
        $stmt = $pdo->prepare("UPDATE initial_cash SET amount = ?, cash_date = NOW() WHERE id = ?");
        $stmt->execute([$amount, $initial['id']]);
    } else {
        // إدخال أول مرة
        $stmt = $pdo->prepare("INSERT INTO initial_cash (amount) VALUES (?)");
        $stmt->execute([$amount]);
    }

    header("Location: initial_cash.php?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الرصيد الافتتاحي</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>الرصيد الافتتاحي للصندوق</h2>

        <?php if (isset($_GET['success'])): ?>
            <div class="message success">تم حفظ الرصيد بنجاح.</div>
        <?php endif; ?>

        <form method="post">
            <label>أدخل الرصيد الافتتاحي:</label>
            <input type="number" name="amount" step="0.01" required value="<?= $initial ? $initial['amount'] : '' ?>">
            <input type="submit" value="<?= $initial ? 'تحديث' : 'حفظ' ?>">
        </form>

        <?php if ($initial): ?>
            <p><strong>آخر تعديل:</strong> <?= $initial['created_at'] ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
