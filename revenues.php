<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// حفظ الإيرادات
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['revenue_date'];
    foreach ($_POST['revenues'] as $category_id => $data) {
        $amount = trim($data['amount']);
        $notes = trim($data['notes']);

        if ($amount !== '' && is_numeric($amount)) {
            $stmt = $pdo->prepare("INSERT INTO revenues (date, amount, source, description, notes) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$date, $amount, $category_id, '', $notes]);
        }
    }
    $success = "✅ تم حفظ الإيرادات الخارجية بنجاح.";
}

// جلب التبويبات
$stmt = $pdo->query("SELECT id, name FROM revenue_categories ORDER BY name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// تاريخ اليوم
$today = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة الإيرادات الخارجية</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="d-flex justify-content-between align-items-center">
    <h3>إضافة الإيرادات الخارجية</h3>
    <?php include 'header.php'; ?>
</header>

<div class="container">
    <div class="card p-4 bg-white">
        <?php if (isset($success)): ?>
            <div class="alert alert-success text-center"><?= $success ?></div>
        <?php endif; ?>

        <main>
            <form method="POST">
            <div class="mb-3 row">
                <label for="revenue_date" class="col-sm-2 col-form-label">تاريخ الإيراد</label>
                <div class="col-sm-4">
                    <input type="date" name="revenue_date" id="revenue_date" class="form-control" value="<?= $today ?>" required>
                </div>
            </div>

            <table class="table table-bordered text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>التبويب</th>
                        <th>المبلغ (دينار)</th>
                        <th>ملاحظات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td><?= htmlspecialchars($cat['name']) ?></td>
                            <td>
                                <input type="number" name="revenues[<?= $cat['id'] ?>][amount]" class="form-control" min="0" step="1000">
                            </td>
                            <td>
                                <input type="text" name="revenues[<?= $cat['id'] ?>][notes]" class="form-control">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary">💾 حفظ الإيرادات</button>
            </div>
        </form>
        </main>
    </div>
</div>

</body>
</html>
