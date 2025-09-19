<?php
// Bao gồm file connect.php để sử dụng kết nối PDO
require_once './db/connect.php'; // Đảm bảo đường dẫn đến file connect.php chính xác

// Truy vấn lấy danh sách món ăn
$sql = "SELECT sanpham_id AS id, sanpham_name AS name, sanpham_gia AS price FROM tbl_sanpham";
try {
    $stmt = $pdo->query($sql);
    $menuData = $stmt->fetchAll(); // Lấy toàn bộ dữ liệu dưới dạng mảng kết hợp
} catch (PDOException $e) {
    die("Truy vấn thất bại: " . $e->getMessage());
}

// Trả về dữ liệu dưới dạng JSON
echo json_encode($menuData);
?>
