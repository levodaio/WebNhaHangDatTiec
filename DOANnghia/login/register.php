<?php
session_start();
include 'config.php';

$error = ""; // Biến lưu trữ thông báo lỗi

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Kiểm tra số điện thoại hợp lệ
    if (!preg_match("/^0[0-9]{9}$/", $phone)) {
        $error = "Số điện thoại không hợp lệ. Vui lòng nhập lại.";
    } else {
        try {
            // Kiểm tra xem username, email hoặc phone đã tồn tại chưa
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email OR phone = :phone");
            $stmt->execute(['username' => $username, 'email' => $email, 'phone' => $phone]);

            if ($stmt->rowCount() > 0) {
                $error = "Tên người dùng, email hoặc số điện thoại đã tồn tại. Vui lòng chọn giá trị khác.";
            } else {
                // Thêm tài khoản mới vào cơ sở dữ liệu
                $stmt = $pdo->prepare("INSERT INTO users (username, fullname, email, phone, password) VALUES (:username, :fullname, :email, :phone, :password)");
                if ($stmt->execute([
                    'username' => $username,
                    'fullname' => $fullname,
                    'email' => $email,
                    'phone' => $phone,
                    'password' => $password,
                ])) {
                    header("Location: login.php");
                    exit;
                } else {
                    $error = "Đăng ký thất bại, vui lòng thử lại.";
                }
            }
        } catch (PDOException $e) {
            $error = "Lỗi hệ thống: " . $e->getMessage();
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="/css/login.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>
<body>

<section class="login-container">
<div class="login-form-left">
        <img src="../images/2.png" alt="Login Image">
    </div>


    
    <section class="register-form" id="registerForm">
        <h2>Đăng ký</h2>
        <?php if (!empty($error)): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form action="register.php" method="post">
            <div class="input-group">
                <label for="username">Tên Đăng Nhập:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="input-group">
                <label for="fullname">Họ và tên:</label>
                <input type="text" id="fullname" name="fullname" required>
            </div>
            <div class="input-group">
                <label for="phone">Số điện thoại:</label>
                <input type="text" id="phone" name="phone" required>
            </div>
            <div class="input-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="input-group">
                <label for="password-register">Mật khẩu:</label>
                <input type="password" id="password-register" name="password" required>
            </div>
            <div class="input-group">
                <label for="confirm-password">Xác nhận mật khẩu:</label>
                <input type="password" id="confirm-password" name="confirm-password" required>
            </div>
            <div class="input-group">
                <button type="submit">Đăng ký</button>
            </div>
            <div class="register-link">
                <p>Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
            </div>
        </form>
    </section>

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