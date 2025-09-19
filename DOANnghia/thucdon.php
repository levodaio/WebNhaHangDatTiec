<?php
// Kết nối cơ sở dữ liệu thông qua connect.php
require_once __DIR__ . '/db/connect.php'; // Đường dẫn chính xác đến file connect.php

// Lấy danh mục từ bảng tbl_danhmuc
$menu_query = "SELECT * FROM tbl_danhmuc";
$stmt = $pdo->query($menu_query);
$menus = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $menus[$row['danhmuc_id']] = $row['danhmuc_name'];
}

// Lấy sản phẩm từ bảng tbl_sanpham
$product_query = "SELECT * FROM tbl_sanpham";
$stmt = $pdo->query($product_query);
$products = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $products[$row['danhmuc_id']][] = $row; // Liên kết sản phẩm với danh mục
}
?>
<?php
include("pages/header.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/thucdon.css">
    <title>Thực đơn</title>
</head>
<body>
<main>
    <div class="thucdon">
        <div class="banner_thucdon" id="banner_thucdon">
            <div class="box_center">
                <h2>
                    <span>Thực đơn đa dạng phong phú</span><br>
                </h2>
                <nav>
                    <a href="#">Trang chủ</a> &middot; 
                    <a href="#">Thực đơn</a>
                </nav>
            </div>
        </div>

        <div class="menu-container">
            <div class="menu-title">DANH SÁCH THỰC ĐƠN</div>
            <div class="separator">⸻⸻⸻</div>
            <div class="menu-description">
                Thực đơn được các chuyên gia hàng đầu thế giới tạo ra, đầy đủ tất cả chất dinh dưỡng cho chúng ta.
            </div>
        </div>

        <div class="menu-thucdon">
            <?php foreach ($menus as $menu_id => $menu_name): ?>
                <div class="menu-column">
                    <h2><?= htmlspecialchars($menu_name); ?></h2>
                    <div class="menu-items">
                        <?php if (!empty($products[$menu_id])): ?>
                            <?php foreach ($products[$menu_id] as $product): ?>
                                <div class="menu-item">
                                    <!-- Hiển thị sản phẩm -->
                                    <?php $imagePath = !empty($product['sanpham_image']) ? "images/{$product['sanpham_image']}" : "images/default.jpg";?>
                                    <img src="<?= htmlspecialchars($imagePath); ?>" alt="Hình ảnh">
                                    <div class="menu-info">
                                        <span class="item-name"><?= htmlspecialchars($product['sanpham_name'] ?? 'Không xác định'); ?></span>
                                        <span class="item-price"><?= isset($product['sanpham_gia']) ? number_format($product['sanpham_gia']) . ' đ' : 'Không có giá'; ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>Không có sản phẩm nào.</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php
include './pages/footer.php';
?>
</body>
</html>
