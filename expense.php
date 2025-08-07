<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// حفظ المصروفات
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['expense_date'];
    foreach ($_POST['amount'] as $category_id => $amount) {
        $amount = trim($amount);
        if ($amount !== '' && is_numeric($amount)) {
            $stmt = $pdo->prepare("INSERT INTO expenses (category_id, amount, expense_date, user_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$category_id, $amount, $date, $user_id]);
        }
    }
    $success = "تم حفظ المصروفات بنجاح.";
}

// جلب التبويبات
$stmt = $pdo->query("SELECT id, name FROM expense_categories ORDER BY name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// تاريخ اليوم
$today = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة المصروفات</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet"> -->
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="custom_expense_readings.css" />
</head>
<body>

<!-- ✅ الهيدر الموحد -->

    
<header class="d-flex justify-content-between align-items-center">
    <h3>إضافة المصاريف</h3>
    <?php include 'header.php'; ?>
</header>

<!-- ✅ المحتوى -->
<div class="container">
    <div class="card p-4 bg-white">
        <?php if (isset($success)): ?>
            <div class="alert alert-success text-center"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3 row">
                <label for="expense_date" class="col-sm-2 col-form-label">تاريخ المصروف</label>
                <div class="col-sm-4">
                    <input type="date" name="expense_date" id="expense_date" class="form-control" value="<?= $today ?>">
                </div>
            </div>

            <table class="table table-bordered text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>اسم المصروف</th>
                        <th>المبلغ (دينار)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td><?= htmlspecialchars($cat['name']) ?></td>
                            <td>
                                <input type="number" name="amount[<?= $cat['id'] ?>]" class="form-control" min="0" step="1000">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary">💾 حفظ المصروفات</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
