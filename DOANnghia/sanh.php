<?php
include './pages/header.php';
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sảnh Tiệc Cưới</title>
    <link rel="stylesheet" type="text/css" href="css/sanh.css">
</head>

<body>
    <main>
        <div class="sanh">
            <!-- Menu chọn sảnh -->
            <section class="intro">
                <h1>Sảnh Trung Tâm Tổ Chức Tiệc</h1>
                <h2>NHÀ HÀNG THU HỒNG</h2>
                <p>Sảnh nhà hàng Thu Hồng – trung tâm tổ chức các dịch vụ tiệc được thiết kế đa dạng, phục vụ cho nhiều loại sự kiện khác nhau, bao gồm hội nghị, hội thảo, tiệc cưới, tiệc sinh nhật, lễ kỷ niệm và các sự kiện đặc biệt khác. Các sảnh tiệc tại đây có sức chứa linh hoạt, từ vài trăm đến hàng ngàn khách mời, đáp ứng nhu cầu tổ chức các sự kiện quy mô lớn và nhỏ. Đội ngũ nhân viên giàu kinh nghiệm sẽ lắng nghe và hỗ trợ khách hàng, đưa ra những ý tưởng sáng tạo để xây dựng một buổi sự kiện hoàn hảo, đáp ứng tối đa mong muốn của quý khách.</p>
                <p>Với từng mục đích khác nhau, Dịch vụ nấu ăn Thu Hồng sẽ sắp xếp sảnh tiệc phù hợp, mang đến không gian và dịch vụ tốt nhất cho mọi loại sự kiện.</p>
            </section>

            <div class="menu">
                <?php
                include './db/connect.php'; // Kết nối cơ sở dữ liệu qua PDO

                try {
                    // Lấy danh sách các sảnh
                    $stmt = $pdo->prepare("SELECT * FROM halls");
                    $stmt->execute();
                    $halls = $stmt->fetchAll();

                    if (count($halls) > 0) {
                        // Hiển thị menu
                        foreach ($halls as $row) {
                            echo '<a href="javascript:void(0)" onclick="showHallInfo(' . htmlspecialchars($row["halls_id"]) . ')">' . htmlspecialchars($row["halls_name"]) . '</a>';
                        }
                    } else {
                        echo "<p>Không có dữ liệu sảnh.</p>";
                    }
                } catch (PDOException $e) {
                    echo "<p>Lỗi kết nối cơ sở dữ liệu: " . $e->getMessage() . "</p>";
                }
                ?>
            </div>

            <!-- Hiển thị thông tin sảnh -->
            <?php
            if (isset($halls) && count($halls) > 0) {
                $first = true;
                foreach ($halls as $row) {
                    $displayClass = $first ? 'show' : ''; // Sảnh đầu tiên hiển thị mặc định
                    echo '
                    <div id="hall_' . htmlspecialchars($row["halls_id"]) . '" class="hall-info ' . $displayClass . '">
                        <div class="divider"></div>
                        <div class="hall-details">
                            <img src="' . htmlspecialchars($row["image"]) . '" alt="' . htmlspecialchars($row["halls_name"]) . '">
                            <div class="info-text">
                                <h3>' . htmlspecialchars($row["halls_name"]) . '</h3>
                                <p><strong>Diện tích:</strong> ' . htmlspecialchars($row["area"]) . ' m²</p>
                                <p><strong>Sức chứa:</strong> ' . htmlspecialchars($row["capacity"]) . '</p>
                                <p><strong>Phong cách:</strong> ' . htmlspecialchars($row["style"]) . '</p>
                                <p><strong>Mô tả:</strong> ' . htmlspecialchars($row["description"]) . '</p>
                            </div>
                        </div>
                        <div class="divider"></div>
                    </div>';
                    $first = false; // Sau khi hiển thị sảnh đầu tiên, thay đổi trạng thái
                }
            }
            ?>
        </div>
    </main>

    <script>
        // Function to show selected hall information
        function showHallInfo(hallId) {
            // Ẩn tất cả các sảnh
            var allHalls = document.querySelectorAll('.hall-info');
            allHalls.forEach(function(item) {
                item.classList.remove('show');
            });

            // Hiển thị sảnh được chọn
            var selectedHall = document.getElementById('hall_' + hallId);
            if (selectedHall) {
                selectedHall.classList.add('show');
            }
        }
    </script>
</body>
<?php
include './pages/footer.php';
?>
</html>
