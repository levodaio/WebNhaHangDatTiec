<?php
$conn = new mysqli('localhost', 'root', '', 'dvnauan');
if ($conn->connect_error) {
    die("Kết nối cơ sở dữ liệu thất bại: " . $conn->connect_error);
}

$guest_count = isset($_GET['guest_count']) ? (int)$_GET['guest_count'] : 0;

if ($guest_count <= 0) {
    echo "<option value=''>Số bàn không hợp lệ</option>";
    exit;
}

$loai_sanh = $guest_count < 5 ? 'Thuong' : 'VIP';

$sanhQuery = "SELECT sanh_id, ten_sanh FROM sanhs WHERE loai_sanh = ? AND trang_thai = 'Trong'";
$stmt = $conn->prepare($sanhQuery);
$stmt->bind_param('s', $loai_sanh);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($sanh = $result->fetch_assoc()) {
        echo "<option value='{$sanh['sanh_id']}'>{$sanh['ten_sanh']}</option>";
    }
} else {
    echo "<option value=''>Không có sảnh phù hợp</option>";
}

$stmt->close();
$conn->close();
?>
