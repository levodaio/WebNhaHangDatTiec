<?php
session_start();
include '../login/config.php'; // Kết nối đến cơ sở dữ liệu

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Kiểm tra nếu form đã được gửi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Kiểm tra xem tệp có được upload không
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['avatar']['tmp_name'];
        $fileName = $_FILES['avatar']['name'];
        $fileSize = $_FILES['avatar']['size'];
        $fileType = $_FILES['avatar']['type'];
        
        // Kiểm tra loại tệp (chỉ cho phép hình ảnh)
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($fileType, $allowedTypes)) {
            die("Chỉ cho phép tệp hình ảnh.");
        }

        // Đặt đường dẫn lưu ảnh
        $uploadFileDir = 'uploads/'; // Thay đổi đường dẫn nếu cần
        $destPath = $uploadFileDir . basename($fileName);

        // Di chuyển tệp đã upload đến thư mục mong muốn
        if(move_uploaded_file($fileTmpPath, $destPath)) {
            // Cập nhật đường dẫn hình ảnh vào cơ sở dữ liệu
            $user_id = $_SESSION['user_id']; // Lấy ID người dùng từ session
            $stmt = $conn->prepare("UPDATE users SET avatar=? WHERE id=?");
            $stmt->bind_param("si", $destPath, $user_id);
            if ($stmt->execute()) {
                echo "Cập nhật ảnh thành công!";
            } else {
                echo "Lỗi: " . $stmt->error;
            }
        } else {
            echo "Không thể di chuyển tệp đến thư mục lưu trữ.";
        }
    } else {
        echo "Lỗi trong quá trình upload.";
    }
}

$conn->close();
?>
