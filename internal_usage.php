<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// جلب قائمة الأذرع
$sql = "SELECT pa.id, pa.name AS arm_name, p.name AS pump_name, pr.name AS product_name, pr.id AS product_id, pr.purchase_price
        FROM pump_arms pa
        JOIN pumps p ON pa.pump_id = p.id
        JOIN products pr ON p.product_id = pr.id";
$arms = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usage_date = $_POST['usage_date'];
    $arm_id = $_POST['arm_id'];
    $quantity = $_POST['quantity'];
    $notes = $_POST['notes'];
    $user_id = $_SESSION['user_id'];

    // جلب معلومات الذراع والمنتج المرتبط
    $stmt = $pdo->prepare("SELECT pa.id, pa.closing_reading, pr.id AS product_id, pr.purchase_price, pr.quantity AS product_quantity
                           FROM pump_arms pa
                           JOIN pumps p ON pa.pump_id = p.id
                           JOIN products pr ON p.product_id = pr.id
                           WHERE pa.id = ?");
    $stmt->execute([$arm_id]);
    $arm = $stmt->fetch();

    if (!$arm) {
        $error = "الذراع غير موجود.";
    } elseif ($quantity > $arm['product_quantity']) {
        $error = "الكمية المطلوبة أكبر من كمية المنتج المتوفرة.";
    } else {
        $pdo->beginTransaction();

        try {
            // 1. حفظ الاستخدام الداخلي
            $stmt = $pdo->prepare("INSERT INTO internal_usages (usage_date, arm_id, quantity, notes, user_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$usage_date, $arm_id, $quantity, $notes, $user_id]);

            // 2. تحديث قراءة الذراع
            $new_reading = $arm['closing_reading'] + $quantity;
            $stmt = $pdo->prepare("UPDATE pump_arms SET closing_reading = ? WHERE id = ?");
            $stmt->execute([$new_reading, $arm_id]);

            // 3. تقليل كمية المنتج
            $stmt = $pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
            $stmt->execute([$quantity, $arm['product_id']]);

            // 4. تسجيل مصروف بقيمة (الكمية * سعر الشراء)
            $cost = $quantity * $arm['purchase_price'];
            $stmt = $pdo->prepare("INSERT INTO expenses (expense_date, category, amount, notes, user_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$usage_date, 'وقود داخلي', $cost, $notes, $user_id]);

            $pdo->commit();
            $success = "تم تسجيل الاستخدام الداخلي بنجاح.";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "حدث خطأ: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>استخدام الوقود الداخلي</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3>تسجيل استخدام الوقود الداخلي</h3>
        <?php include 'header.php'; ?>
    </header>

<main class="container">
    <h3>تسجيل استخدام الوقود الداخلي</h3>

    <?php if ($success): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <label for="usage_date">التاريخ:</label>
        <input type="date" id="usage_date" name="usage_date" value="<?= date('Y-m-d') ?>" required>

        <label for="arm_id">اختر الذراع:</label>
        <select name="arm_id" id="arm_id" required>
            <option value="">-- اختر --</option>
            <?php foreach ($arms as $arm): ?>
                <option value="<?= $arm['id'] ?>">
                    <?= $arm['arm_name'] ?> (<?= $arm['pump_name'] ?> - <?= $arm['product_name'] ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label for="quantity">الكمية (لتر):</label>
        <input type="number" name="quantity" id="quantity" step="0.01" required>

        <label for="notes">ملاحظات:</label>
        <textarea name="notes" id="notes"></textarea>

        <button type="submit">حفظ</button>
    </form>
</main>
</body>
</html>
