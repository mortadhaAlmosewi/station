<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// جلب المنتجات مع سعر الشراء
$stmt = $pdo->query("SELECT id, name, purchase_price FROM products");
$products = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $price_per_unit = $_POST['price_per_unit']; // غيرت الاسم هنا
    $purchase_date = $_POST['purchase_date'];   // غيرت الاسم هنا

    // إدخال عملية الشراء في جدول المشتريات
    $stmt = $pdo->prepare("INSERT INTO purchases (product_id, quantity, price_per_unit, total_price, purchase_date) VALUES (?, ?, ?, ?, ?)");
    $total_price = $quantity * $price_per_unit;
    $stmt->execute([$product_id, $quantity, $price_per_unit, $total_price, $purchase_date]);

    // تحديث الكمية في جدول المنتجات
    $stmt = $pdo->prepare("UPDATE products SET quantity = quantity + ? WHERE id = ?");
    $stmt->execute([$quantity, $product_id]);

    header("Location: purchases.php?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>إضافة مشتريات</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="d-flex justify-content-between align-items-center">
    <h3>صفحة المشتريات</h3>
    <?php include 'header.php'; ?>
</header>

<main>
<div class="container">
    <h2>إضافة عملية شراء</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="success">تمت الإضافة بنجاح.</div>
    <?php endif; ?>

    <form method="POST" class="form-grid">
        <label for="product_id">المنتج:</label>
        <select name="product_id" id="product_id" required onchange="updatePrice(this)">
            <option value="">اختر المنتج</option>
            <?php foreach ($products as $product): ?>
                <option value="<?= $product['id'] ?>" data-price="<?= $product['purchase_price'] ?>">
                    <?= htmlspecialchars($product['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="quantity">الكمية:</label>
        <input type="number" name="quantity" id="quantity" min="1" required>
                
        <label for="price_per_unit">سعر الشراء:</label>
        <input type="number" id="price_per_unit" step="0.01" readonly>
        <input type="hidden" name="price_per_unit" id="price_per_unit_hidden">

        <label for="purchase_date">التاريخ:</label>
        <input type="date" id="purchase_date" value="<?= date('Y-m-d') ?>" readonly>
        <input type="hidden" name="purchase_date" id="purchase_date_hidden" value="<?= date('Y-m-d') ?>">

        <button type="submit" class="btn">إضافة</button>
    </form>
</div>
</main>
<script>
   function updatePrice(select) {
    const selectedOption = select.options[select.selectedIndex];
    const price = selectedOption.getAttribute('data-price');
    document.getElementById('price_per_unit').value = price;
    document.getElementById('price_per_unit_hidden').value = price;
}

</script>

</body>
</html>
