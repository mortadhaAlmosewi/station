<?php
require 'db.php';

if (!isset($_GET['arm_id'])) {
    echo 0;
    exit;
}

$arm_id = intval($_GET['arm_id']);

$stmt = $pdo->prepare("SELECT closing_reading FROM readings WHERE arm_id = ? ORDER BY reading_date DESC, id DESC LIMIT 1");
$stmt->execute([$arm_id]);
$lastClosing = $stmt->fetchColumn();

echo $lastClosing !== false ? $lastClosing : 0;
