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
    <!-- Thư viện FontAwesome để sử dụng icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="css/header.css">
    <link rel="stylesheet" type="text/css" href="css/footer.css">
    <link rel="stylesheet" type="text/css" href="css/gioithieu.css">
    <link rel="stylesheet" type="text/css" href="css/banner.css">
    <script src="js/banner.js"></script>
    <title>Web dịch vụ nấu ăn nhà hàng giới thiệu</title>
</head>

<body>
<?php
    include("pages/header.php");
?>
    <main>
        <section class="slider">
            <div class="list">
                <?php
                // Mảng chứa đường dẫn đến hình ảnh banner
                $banners = ["banner1.jpg", "bannner2.jpg", "banner5.jpg", "banner6.jpg", "banner3.jpg", "bannner4.jpg"];
                foreach ($banners as $banner) {
                    echo "<div class='item'><img src='images/$banner' alt=''></div>";
                }
                ?>
            </div>
            <div class="buttons">
                <button id="prev">
                    <
                        <button id="next">></button>
            </div>
            <ul class="dots">
                <?php for ($i = 0; $i < count($banners); $i++) : ?>
                <li class="<?php echo $i === 0 ? 'active' : ''; ?>"></li>
                <?php endfor; ?>
            </ul>
        </section>

        <section class="services">
            <?php
            include('db/connect.php'); // Kết nối với cơ sở dữ liệu bằng PDO

            // Lấy dữ liệu từ bảng tbl_dichvu
            $sql = "SELECT * FROM tbl_dichvu ORDER BY dichvu_id ASC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            // Duyệt qua các bản ghi và hiển thị
            while ($service = $stmt->fetch(PDO::FETCH_ASSOC)) {
                // Kiểm tra xem có hình ảnh hay không, nếu không thì dùng default.jpg
                $imagePath = !empty($service['dichvu_img']) ? "images/{$service['dichvu_img']}" : "images/default.jpg";
                ?>
                <div class="service-item">
                    <div class="service-item-left">
                        <h3><span class="service-highlight"><?php echo htmlspecialchars($service['dichvu_name']); ?></span></h3>
                        <p><?php echo htmlspecialchars($service['dichvu_mota']); ?></p>
                    </div>
                    <div class="service-item-right">
                        <img src="<?php echo $imagePath; ?>" alt="Hình ảnh <?php echo htmlspecialchars($service['dichvu_name']); ?>">
                    </div>
                </div>
                <?php
            }
            ?>
        </section>

    </main>
</body>
<?php
include './pages/footer.php';
?>
</html>
