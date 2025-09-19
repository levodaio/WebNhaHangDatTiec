<?php
$host = 'localhost';        // Máy chủ
$db = 'dvnauan';            // Tên cơ sở dữ liệu
$user = 'root';             // Tài khoản MySQL
$pass = '';                 // Mật khẩu (trống)
$charset = 'utf8mb4';       // Bộ mã ký tự

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>