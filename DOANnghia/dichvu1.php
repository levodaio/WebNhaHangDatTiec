<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/2.5.0/remixicon.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="js/mainxin.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.2.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="css/header.css">
    <link rel="stylesheet" type="text/css" href="css/footer.css">
    <link rel="stylesheet" type="text/css" href="css/dichvu1.css">
    <link rel="stylesheet" type="text/css" href="css/banner2.css">
    <script src="js/bannerdv.js"></script>
    <title>Web Dịch Vụ Nấu Ăn Nhà Hàng</title>
</head>

<body>
    <?php include("pages/header.php"); ?>

    <main>
        <div class="container">
            <div class="introduce-top">
                <h2>DỊCH VỤ CỦA CHÚNG TÔI</h2>
                <p>Đây là những dịch vụ được quan tâm, ưa chuộng nhất hiện nay.</p>
            </div>
            <div class="introduce">
                <?php
                include './db/connect.php'; // Kết nối cơ sở dữ liệu qua PDO

                // Mảng icon và đường dẫn
                $services = [
                    ["icon" => "https://img.icons8.com/?size=100&id=0XuJZa07kUp4&format=png&color=000000"],
                    ["icon" => "https://img.icons8.com/?size=100&id=suOQf2HE4Obi&format=png&color=000000"],
                    ["icon" => "https://img.icons8.com/?size=100&id=PEmFcgjhBgKF&format=png&color=000000"],
                    ["icon" => "https://img.icons8.com/?size=100&id=43218&format=png&color=000000"],
                    ["icon" => "https://img.icons8.com/?size=100&id=mtro6UfgvCYA&format=png&color=000000"],
                    ["icon" => "https://img.icons8.com/?size=100&id=12191&format=png&color=000000"]
                ];

                try {
                    // Truy vấn dữ liệu từ bảng tbl_dichvu
                    $stmt = $pdo->prepare("SELECT dichvu_id, dichvu_name, dichvu_mota FROM tbl_dichvu");
                    $stmt->execute();
                    $services_data = $stmt->fetchAll();

                    // Hiển thị dữ liệu
                    $index = 0; // Dùng để gán icon cho từng dịch vụ
                    if (count($services_data) > 0) {
                        foreach ($services_data as $row) {
                            $dichvu_id = $row['dichvu_id']; // Lấy id dịch vụ
                            $icon = $services[$index % count($services)]['icon']; // Dùng icon tuần hoàn

                            // Tạo link dẫn đến dịch vụ
                            $link = "dathang.php?dichvu_id=" . $dichvu_id;

                            echo "<div class='introduce-iteam'>";
                            echo "<a href='{$link}' class='service-item'>"; // Sử dụng biến $link
                            echo "<img src='{$icon}' alt='{$row['dichvu_name']}' class='service-icon'>";
                            echo "<h3>{$row['dichvu_name']}</h3>";
                            echo "<p>{$row['dichvu_mota']}</p>";
                            echo "</a>";
                            echo "</div>";

                            $index++;
                        }
                    } else {
                        echo "<p>Không có dịch vụ nào để hiển thị.</p>";
                    }
                } catch (PDOException $e) {
                    echo "<p>Lỗi khi truy xuất dữ liệu: " . $e->getMessage() . "</p>";
                }
                ?>
            </div>

            <section class="slider-introduce">
                <div class="list-introduce">
                    <div class="item-a"><img src="images/banner1.jpg" alt=""></div>
                    <div class="item-a"><img src="images/bannner2.jpg" alt=""></div>
                    <div class="item-a"><img src="images/banner5.jpg" alt=""></div>
                    <div class="item-a"><img src="images/banner6.jpg" alt=""></div>
                    <div class="item-a"><img src="images/banner3.jpg" alt=""></div>
                    <div class="item-a"><img src="images/bannner4.jpg" alt=""></div>
                </div>
                <div class="buttons-a">
                    <button id="prev"><</button>
                    <button id="next">></button>
                </div>
                <ul class="dots">
                    <li class="active"></li>
                    <li></li>
                    <li></li>
                    <li></li>
                    <li></li>
                </ul>
            </section>
        </div>
    </main>
</body>
<?php
include './pages/footer.php';
?>
</html>
