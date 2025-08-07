<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// حذف منتج (إذا وصل id للحذف)
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    // حذف المنتج من الجدول
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$delete_id]);
    header("Location: products.php");
    exit;
}

// إضافة منتج جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    if ($name) {
        // تحقق من التكرار
        $stmt = $pdo->prepare("SELECT id FROM products WHERE name = ?");
        $stmt->execute([$name]);
        if ($stmt->fetch()) {
            $error = "هذا المنتج موجود مسبقاً!";
        } else {
            // إضافة منتج جديد مع قيم افتراضية للأسعار والكمية
            $stmt = $pdo->prepare("INSERT INTO products (name, purchase_price, selling_price, quantity) VALUES (?, 0, 0, 0)");
            if ($stmt->execute([$name])) {
                $success = "تم إضافة المنتج بنجاح!";
            } else {
                $error = "حدث خطأ أثناء الإضافة.";
            }
        }
    } else {
        $error = "الرجاء إدخال اسم المنتج.";
    }
}

// تحديث الأسعار والكمية
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach ($_POST['products'] as $id => $productData) {
        $purchase_price = floatval($productData['purchase_price']);
        $selling_price = floatval($productData['selling_price']);
        $quantity = intval($productData['quantity']);
        $stmt = $pdo->prepare("UPDATE products SET purchase_price = ?, selling_price = ?, quantity = ? WHERE id = ?");
        $stmt->execute([$purchase_price, $selling_price, $quantity, $id]);
    }
    $success = "تم تحديث بيانات المنتجات.";
}

// جلب جميع المنتجات
$stmt = $pdo->query("SELECT * FROM products ORDER BY name");
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>إدارة المنتجات</title>
    <link rel="stylesheet" href="style.css" />
    <style>
        form.update-products input[type=number] {
            width: 90px;
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
            text-align: center;
        }
        table th, table td {
            text-align: center;
            padding: 8px;
        }
        .delete-link {
            color: #e53935;
            font-weight: bold;
            text-decoration: none;
        }
        .delete-link:hover {
            color: #b71c1c;
        }
        button.update-btn {
            background-color: #1565c0;
            color: white;
            font-weight: bold;
            padding: 10px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
        }
        button.update-btn:hover {
            background-color: #0d3d7a;
        }
    </style>
</head>
<body>

<header class="d-flex justify-content-between align-items-center">
    <h3>إدارة المنتجات</h3>
    <?php include 'header.php'; ?>
</header>

<main>
    <?php if (isset($error)): ?>
        <div style="color:#e53935; font-weight:bold; margin-bottom:20px; text-align:center;">
            <?=htmlspecialchars($error)?>
        </div>
    <?php endif; ?>

    <?php if (isset($success)): ?>
        <div style="color:#2e7d32; font-weight:bold; margin-bottom:20px; text-align:center;">
            <?=htmlspecialchars($success)?>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <label for="name">اسم المنتج</label>
        <input type="text" id="name" name="name" placeholder="مثال: البنزين العادي" required>
        <button type="submit">إضافة</button>
    </form>

    <form method="post" class="update-products" action="">
        <input type="hidden" name="update" value="1" />
        <table>
            <thead>
                <tr>
                    <th>الرقم</th>
                    <th>اسم المنتج</th>
                    <th>سعر الشراء</th>
                    <th>سعر المبيع</th>
                    <th>الكمية</th>
                    <th>حذف</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($products): ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?=htmlspecialchars($product['id'])?></td>
                            <td><?=htmlspecialchars($product['name'])?></td>
                            <td>
                                <input type="number" name="products[<?= $product['id'] ?>][purchase_price]" step="0.01" value="<?= htmlspecialchars($product['purchase_price']) ?>" required>
                            </td>
                            <td>
                                <input type="number" name="products[<?= $product['id'] ?>][selling_price]" step="0.01" value="<?= htmlspecialchars($product['selling_price']) ?>" required>
                            </td>
                            <td>
                                <input type="number" name="products[<?= $product['id'] ?>][quantity]" value="<?= htmlspecialchars($product['quantity']) ?>" readonly>
                            </td>
                            <td>
                                <a class="delete-link" href="?delete_id=<?= $product['id'] ?>" onclick="return confirm('هل تريد حذف هذا المنتج؟')">🗑️ حذف</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6">لا توجد منتجات مسجلة.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <button class="update-btn" type="submit">تحديث المنتجات</button>
    </form>
</main>

</body>
</html>
