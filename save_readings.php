<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['readings'])) {
    $readings = $_POST['readings'];

    $stmt = $pdo->prepare("
        INSERT INTO readings (
            arm_id, user_id, reading_date, opening_reading, closing_reading, sales_amount
        ) VALUES (?, ?, ?, ?, ?, ?)
    ");

    foreach ($readings as $reading) {
        $arm_id = intval($reading['arm_id']);
        $opening = floatval($reading['opening']);
        $closing = floatval($reading['closing']);
        $reading_date = date('Y-m-d');

        // نجيب سعر المبيع من المنتج المرتبط بالذراع
        $priceStmt = $pdo->prepare("
            SELECT products.selling_price 
            FROM pump_arms 
            JOIN products ON pump_arms.product_id = products.id 
            WHERE pump_arms.id = ?
        ");
        $priceStmt->execute([$arm_id]);
        $selling_price = $priceStmt->fetchColumn();

        // حساب فرق العداد والمبيعات
        $difference = max(0, $closing - $opening);
        $sales_amount = $difference * floatval($selling_price);

        // تنفيذ الإدخال
        $stmt->execute([
            $arm_id,
            $user_id,
            $reading_date,
            $opening,
            $closing,
            $sales_amount
        ]);
    }

    header("Location: readings.php?success=1");
    exit;
} else {
    echo "Invalid request.";
}
