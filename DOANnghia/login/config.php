<?php
// Cấu hình kết nối cơ sở dữ liệu
$host = 'localhost';        // Máy chủ
$db = 'dvnauan';            // Tên cơ sở dữ liệu
$user = 'root';             // Tài khoản MySQL
$pass = '';                 // Mật khẩu (trống)
$charset = 'utf8mb4';       // Bộ mã ký tự

// Tạo DSN và thiết lập tùy chọn PDO
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Báo lỗi dưới dạng ngoại lệ
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Trả dữ liệu dạng mảng liên kết
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Sử dụng chuẩn prepared statements
];

// Tạo kết nối PDO
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
