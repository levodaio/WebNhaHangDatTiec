<?php
session_start();
include 'config.php'; // Đảm bảo config.php chứa thông tin kết nối DB

$error_message = ''; // Khai báo biến chứa thông báo lỗi

// Kiểm tra xem form đã được gửi và các giá trị tồn tại trong $_POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = isset($_POST['username']) ? $_POST['username'] : null;
    $password = isset($_POST['password']) ? $_POST['password'] : null;

    if ($username && $password) {
        try {
            // Lấy thông tin người dùng từ cơ sở dữ liệu
            $stmt = $pdo->prepare("SELECT id, password, fullname, role_id FROM users WHERE username = :username");
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch();

            if ($user) {
                // Kiểm tra mật khẩu
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role_id'] = $user['role_id'];
                    $_SESSION['fullname'] = $user['fullname'];

                    // Thông báo chào mừng sau khi đăng nhập thành công
                    // Chuyển hướng đến trang phù hợp (tuỳ chọn)
                    if ($user['role_id'] == 1) {
                        header("Location: ../admin/danhmuc.php");
                    } else {
                        header("Location: ../index.php");
                    }
                    exit();
                } else {
                    $error_message = 'Mật khẩu không đúng.';
                }
            } else {
                $error_message = 'Tên người dùng không tồn tại.';
            }
        } catch (PDOException $e) {
            $error_message = 'Lỗi hệ thống: ' . $e->getMessage();
        }
    } else {
        $error_message = 'Vui lòng nhập đầy đủ tên người dùng và mật khẩu.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="/css/login.css">
</head>
<body>

<section class="login-container">
    <div class="login-form-left">
        <img src="../images/2.png" alt="Login Image">
    </div>

    <div class="login-form">
        <h2>Đăng nhập</h2>
        <form action="" method="POST">
            <!-- Hiển thị thông báo lỗi nếu có -->
            <?php if (!empty($error_message)): ?>
                <div class="error-message">
                    <p><?php echo htmlspecialchars($error_message); ?></p>
                </div>
            <?php endif; ?>
            <div class="input-group">
                <label for="username">Tài khoản:</label>
                <input type="text" id="username" name="username" placeholder="Điền tài khoản" required>
            </div>
            <div class="input-group">
                <label for="password">Mật khẩu:</label>
                <input type="password" id="password" name="password" placeholder="Điền mật khẩu" required>
            </div>
            <div class="input-group">
                <button type="submit">Đăng nhập</button>
            </div>
        </form>
        <div class="register-link">
            <p>Bạn chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
        </div>
    </div>
</section>

</body>
<script>
    function showRegisterForm() {
        document.getElementById("registerForm").style.display = "block";
        document.querySelector(".login-form").style.display = "none";
    }

    function showLoginForm() {
        document.getElementById("registerForm").style.display = "none";
        document.querySelector(".login-form").style.display = "block";
    }
</script>
</html>
