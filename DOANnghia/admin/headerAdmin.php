
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="/css/admin.css" rel="stylesheet" type="text/css" media="all" />
    <link rel="stylesheet" type="text/css" href="/css/header.css">
    <script src="js/mainxin.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.2.0/fonts/remixicon.css" rel="stylesheet">
    
</head>
<body>
    <section class="admin-content">
        <div class="admin-content-left">
            <a href="#" class="nav__logo">
                <img src="../images/Logo3.png" alt="">                  
            </a>
            <ul>
                <div class="header-icons">
                    <div class="login">
                        <li class="has-dropdown">
                            <a href="../gioithieu.php" class="logout">TRANG CHỦ</a>
                            
                        </li>
                        <li class="has-dropdown">
                            <a href="/login/logout.php" class="logout">ĐĂNG XUẤT</a>
                        </li>
                    </div>
                </div>
            </ul>
            <ul>
                <li class="has-dropdown"><a href="danhmuc.php">Danh mục món</a>
                    <ul>
                        <li><a href="danhmuc.php">Thông tin danh mục món</a></li>
                    </ul>
                </li>
                <li class="has-dropdown"><a href="dichvu.php">Dịch vụ</a>
                    <ul>
                        <li><a href="dichvu.php">Thông tin dịch vụ</a></li>
                    </ul>
                </li>
                <li class="has-dropdown"><a href="sanh.php">Sảnh</a>
                    <ul>
                        <li><a href="sanh.php">Quản lý sảnh</a></li>
                    </ul>
                </li>
                <li class="has-dropdown"><a href="sanpham.php">Món ăn</a>
                    <ul>
                        <li><a href="sanpham.php">Quản lý món ăn</a></li>
                    </ul>
                </li>
                <li class="has-dropdown"><a href="menu.php">Thực đơn</a>
                    <ul>
                        <li><a href="menu.php">Danh sách thực đơn</a></li>
                    </ul>
                </li>
                <li class="has-dropdown"><a href="donhang.php">Đơn hàng</a>
                    <ul>
                        <li><a href="donhang.php">Danh sách đơn hàng</a></li>
                    </ul>
                </li>
                <li class="has-dropdown"><a href="thongke.php">Thống kê đơn hàng</a>
                    <ul>
                        <li><a href="thongke.php">Thống kê</a></li>
                    </ul>
                </li>
                <li class="has-dropdown"><a href="khachhang.php">Thành viên</a>
                    <ul>
                        <li><a href="khachhang.php">Danh sách thành viên</a></li>
                    </ul>
                </li>
            </ul>
            
        </div>
        
    </section>
</body>
</html>