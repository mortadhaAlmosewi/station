<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$success = '';
$error = '';

// جلب المنتجات من قاعدة البيانات
$stmt = $pdo->query("SELECT id, name, quantity, purchase_price FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// معالجة النموذج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $leakage_date = $_POST['leakage_date'];
    $quantity = $_POST['quantity'];
    $notes = $_POST['notes'] ?? '';

    // جلب سعر الشراء للمنتج
    $stmt = $pdo->prepare("SELECT purchase_price, quantity FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if ($product) {
        $price = $product['purchase_price'];
        $available_qty = $product['quantity'];

        if ($quantity > $available_qty) {
            $error = "الكمية المطلوبة أكبر من الكمية المتوفرة في المستودع.";
        } else {
            $value = $quantity * $price;

            // حفظ بيانات النضوح
            $stmt = $pdo->prepare("INSERT INTO leakages (product_id, leakage_date, quantity, value, notes) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$product_id, $leakage_date, $quantity, $value, $notes]);

            // تقليل الكمية من جدول المنتجات
            $stmt = $pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
            $stmt->execute([$quantity, $product_id]);

            $success = "تم تسجيل النضوح بنجاح.";
        }
    } else {
        $error = "المنتج غير موجود.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل النضوح</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
<main>
    <h2>تسجيل حالة نضوح</h2>

    <?php if ($success): ?>
        <div class="success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <label for="product_id">المنتج:</label>
        <select name="product_id" id="product_id" required>
            <option value="">-- اختر المنتج --</option>
            <?php foreach ($products as $product): ?>
                <option value="<?= $product['id'] ?>">
                    <?= htmlspecialchars($product['name']) ?> (المتوفر: <?= $product['quantity'] ?> لتر)
                </option>
            <?php endforeach; ?>
        </select>

        <label for="leakage_date">تاريخ النضوح:</label>
        <input type="date" name="leakage_date" id="leakage_date" value="<?= date('Y-m-d') ?>" required>

        <label for="quantity">الكمية (لتر):</label>
        <input type="number" name="quantity" id="quantity" step="0.01" min="0.01" required>

        <label for="notes">ملاحظات:</label>
        <textarea name="notes" id="notes"></textarea>

        <button type="submit">حفظ النضوح</button>
    </form>
</main>
</body>
</html>
