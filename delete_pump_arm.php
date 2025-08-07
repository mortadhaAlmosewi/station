<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $pdo->prepare("DELETE FROM pump_arms WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: pump_arms.php");
exit;
