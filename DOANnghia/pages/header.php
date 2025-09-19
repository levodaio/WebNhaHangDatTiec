<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Bắt đầu session nếu chưa có
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/2.5.0/remixicon.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="js/mainxin.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.2.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="/css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>web dịch vụ nấu ăn nhà hàng</title>
</head>

<body>
    <header class="header">
        <div class="container">
            <div class="nav__left">
                <a href="#" class="nav__logo">
                    <img src="/images/Logo3.png" alt="Logo">
                </a>
                <div class="social-icons">
                    <a href="https://www.facebook.com/dai.levo.52" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/levo.dai/" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@dailevo4" target="_blank"><i class="fab fa-tiktok"></i></a>
                    <a href="https://maps.app.goo.gl/dZayWscXemCHsPvw5" target="_blank"><i
                            class="fas fa-map-marker-alt"></i></a>
                </div>
            </div>

            <nav class="nav__menu">
                <ul>
                    <li><a href="/index.php" class="nav__link">Trang chủ</a></li>
                    <li><a href="/gioithieu.php" class="nav__link">Giới thiệu</a></li>
                    <li><a href="/sanh.php" class="nav__link">Sảnh tiệc</a></li>
                    <li><a href="/thucdon.php" class="nav__link">Thực đơn</a></li>
                    <li><a href="/dichvu1.php" class="nav__link">Dịch vụ</a></li>
                </ul>
            </nav>
            <div class="header-icons">
                <?php if (isset($_SESSION['user_id'])): ?>
                <div class="welcome-message">
                    <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1): ?>
                    <!-- Nếu là admin -->
                    <a href="/admin/danhmuc.php">
                        <p class="welcome-text">Quay Lại <?php echo htmlspecialchars($_SESSION['fullname']); ?></p>
                    </a>
                    <?php else: ?>
                    <!-- Nếu là user -->
                    <a href="/user/user1.php">
                        <p class="welcome-text">Chào mừng : <?php echo htmlspecialchars($_SESSION['fullname']); ?></p>
                    </a>
                    <?php endif; ?>
                </div>

                <div class="login">
                    <a href="/login/logout.php" class="logout">ĐĂNG XUẤT</a>

                    <?php else: ?>
                    <a href="/login/login.php" class="login-link">ĐĂNG NHẬP</a>
                    <?php endif; ?>
                </div>
            </div>
    </header>
</body>

</html>