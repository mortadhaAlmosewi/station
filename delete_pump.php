<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // حذف المضخة
    $stmt = $pdo->prepare("DELETE FROM pumps WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: pumps.php");
exit;
