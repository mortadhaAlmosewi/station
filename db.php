<?php
// db.php
$host = 'localhost';
$db   = 'fuel_station';
$user = 'root';    // غيّر حسب إعداداتك
$pass = '';        // غيّر حسب إعداداتك
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // الاتصال ناجح
    // echo "اتصال بقاعدة البيانات ناجح";
} catch (PDOException $e) {
    exit('فشل الاتصال بقاعدة البيانات: ' . $e->getMessage());
}
