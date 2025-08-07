<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['readings']) || !is_array($_POST['readings'])) {
        die("لا توجد قراءات مرسلة.");
    }

    foreach ($_POST['readings'] as $arm_id => $reading) {
        if (!isset($reading['closing']) || $reading['closing'] === '' || !is_numeric($reading['closing'])) {
            continue; // تجاهل إذا لم يتم إدخال قراءة ختامية
        }

        $closing = floatval($reading['closing']);

        // جلب القراءة السابقة (الافتتاحية) والمنتج المرتبط بالذراع
        $stmt = $pdo->prepare("
            SELECT 
                pump_arms.closing_reading AS opening_reading,
                pumps.product_id
            FROM pump_arms
            JOIN pumps ON pump_arms.pump_id = pumps.id
            WHERE pump_arms.id = ?
        ");
        $stmt->execute([$arm_id]);
        $armData = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$armData) continue;

        $opening = $armData['opening_reading'];
        $product_id = $armData['product_id'];
        $sales_amount = $closing - $opening;

        // إدخال المبيعات فقط إذا الفرق موجب (لا تدخل سالب)
        if ($sales_amount < 0) continue;

        $stmt = $pdo->prepare("
            INSERT INTO readings (arm_id, user_id, reading_date, sales_amount)
            VALUES (?, ?, CURDATE(), ?)
        ");
        $stmt->execute([$arm_id, $user_id, $sales_amount]);

        // تحديث القراءة الختامية الجديدة كافتتاحية جديدة
        $stmt = $pdo->prepare("UPDATE pump_arms SET closing_reading = ? WHERE id = ?");
        $stmt->execute([$closing, $arm_id]);

        // طرح الكمية من جدول المنتجات
        $stmt = $pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
        $stmt->execute([$sales_amount, $product_id]);
    }

    header("Location: readings.php?success=تم حفظ القراءات بنجاح");
    exit;
}




// جلب بيانات الأذرع مع المنتجات والمضخات وقراءات pump_arms
$stmt = $pdo->query("
    SELECT 
        products.id AS product_id, products.name AS product_name, products.quantity, products.selling_price,
        pumps.id AS pump_id, pumps.name AS pump_name,
        pump_arms.id AS arm_id, pump_arms.name AS arm_name,
        pump_arms.closing_reading
    FROM pump_arms
    JOIN pumps ON pump_arms.pump_id = pumps.id
    JOIN products ON pumps.product_id = products.id
    ORDER BY products.id, pumps.id, pump_arms.id
");

$data = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $prod_id = $row['product_id'];
    $pump_id = $row['pump_id'];

    if (!isset($data[$prod_id])) {
        $data[$prod_id] = [
            'name' => $row['product_name'],
            'quantity' => $row['quantity'],
            'selling_price' => $row['selling_price'],
            'pumps' => [],
        ];
    }

    if (!isset($data[$prod_id]['pumps'][$pump_id])) {
        $data[$prod_id]['pumps'][$pump_id] = [
            'name' => $row['pump_name'],
            'arms' => [],
        ];
    }

    $data[$prod_id]['pumps'][$pump_id]['arms'][] = [
        'id' => $row['arm_id'],
        'name' => $row['arm_name'],
        'closing_reading' => $row['closing_reading'],
    ];
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>قراءات الأذرع</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>

<header>
    <h3>قراءات الأذرع</h3>
    <?php include 'header.php'; ?>
</header>

<main>

<?php if (isset($success)): ?>
    <div style="color: green; font-weight: bold; margin-bottom: 10px;">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<form method="POST" id="readingsForm">
    <?php foreach ($data as $product): ?>
        <div class="product-box">
            <h4><?= htmlspecialchars($product['name']) ?></h4>
            <div>الكمية المتوفرة: <?= htmlspecialchars($product['quantity']) ?></div>
            <div>سعر المبيع: <?= number_format($product['selling_price'], 2) ?> د.ع</div>

            <?php foreach ($product['pumps'] as $pump): ?>
                <div class="pump-title">المضخة: <?= htmlspecialchars($pump['name']) ?></div>

                <?php foreach ($pump['arms'] as $arm): ?>
                    <div class="readings-row" style="margin-bottom:10px;">
                        <label><?= htmlspecialchars($arm['name']) ?></label>
                        <!-- العداد الافتتاحي يجي من الختامي السابق -->
                        <input
                            type="number"
                            name="readings[<?= $arm['id'] ?>][opening]"
                            value="<?= htmlspecialchars($arm['closing_reading']) ?>"
                            readonly
                            step="0.01"
                            style="width: 130px; margin-left: 10px;"
                        />
                        <input
                            type="number"
                            name="readings[<?= $arm['id'] ?>][closing]"
                            placeholder="ادخل العداد الختامي"
                            step="0.01"
                            
                            style="width: 130px; margin-left: 10px;"
                        />
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

    <button type="submit">💾 حفظ القراءات</button>
</form>

</main>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('input[name$="[closing]"]').forEach(input => {
        input.addEventListener('input', function () {
            const row = this.closest('.readings-row');
            const openingInput = row.querySelector('input[name$="[opening]"]');
            const salesText = row.querySelector('.sales-text');

            const openVal = parseFloat(openingInput.value) || 0;
            const closeVal = parseFloat(this.value) || 0;
            let diff = closeVal - openVal;
            diff = diff >= 0 ? diff : 0;

            // لو تريد عرض المبيع في الواجهة اضف عنصر عرض هنا (مثل span أو input readonly)
            if (!salesText) {
                const span = document.createElement('span');
                span.classList.add('sales-text');
                span.style.marginRight = '15px';
                span.style.fontWeight = 'bold';
                span.innerText = `المبيع: ${diff.toFixed(2)}`;
                row.appendChild(span);
            } else {
                salesText.innerText = `المبيع: ${diff.toFixed(2)}`;
            }
        });
    });
});
</script>

</body>
</html>
