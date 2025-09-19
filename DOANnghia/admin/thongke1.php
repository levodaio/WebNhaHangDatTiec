<?php
include('../db/connect_pdo.php');

// Hàm lấy thống kê theo ngày
function getDailyStats($con) {
    $query = "
        SELECT DATE(order_date) AS order_date, COUNT(*) AS order_count, SUM(total_price) AS total_revenue
        FROM orders
        GROUP BY DATE(order_date)
        ORDER BY DATE(order_date) DESC
    ";
    return $con->query($query)->fetchAll(PDO::FETCH_ASSOC);
}

// Hàm lấy đơn hàng theo ngày đã chọn
function getOrdersByDate($con, $selected_date) {
    $formatted_date = date('Y-m-d', strtotime($selected_date));
    $query = "
        SELECT order_id, total_price, tinhtrang 
        FROM orders 
        WHERE DATE(order_date) = ?
        ORDER BY order_date DESC
    ";
    $stmt = $con->prepare($query);
    $stmt->execute([$formatted_date]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Khởi tạo giá trị mặc định
$message = '';
$orders = [];

// Lấy thống kê theo ngày
$daily_stats = getDailyStats($con);

// Xử lý khi người dùng gửi ngày
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_date = $_POST['selected_date'];
    
    // Lấy các đơn hàng theo ngày đã chọn
    $orders = getOrdersByDate($con, $selected_date);

    // Kiểm tra nếu không có đơn hàng
    if (empty($orders)) {
        $message = "Không có đơn hàng nào vào ngày $selected_date.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../css/admin.css" rel="stylesheet" type="text/css" media="all" />
    <title>Thống kê đơn hàng theo ngày</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        form {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            background-color: #f9f9f9;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        form label {
            font-weight: bold;
            font-size: 16px;
        }

        form input[type="date"] {
            padding: 8px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        form button {
            padding: 8px 16px;
            font-size: 16px;
            color: #fff;
            background-color: rgb(11, 11, 11);
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        form button:hover {
            background-color: rgb(131, 133, 135);
        }
    </style>
</head>

<body>
    <section class="admin-content">
        <?php include("headerAdmin.php"); ?>
        <div class="admin-content-right">
            <h1>Thống kê đơn hàng theo ngày</h1>

            <!-- Form nhập ngày -->
            <form method="POST" action="">
                <label for="selected_date">Thời gian:</label>
                <input type="date" id="selected_date" name="selected_date" required>
                <button type="submit">Xem thống kê</button>
            </form>

            <!-- Hiển thị thông báo nếu không có đơn hàng -->
            <?php if ($message): ?>
            <p style="color: red; font-weight: bold;">
                <?php echo htmlspecialchars($message); ?>
            </p>
            <?php endif; ?>

            <!-- Hiển thị bảng đơn hàng cụ thể nếu có -->
            <?php if (!empty($orders)): ?>
            <h2>Kết quả thống kê ngày: <?php echo htmlspecialchars($selected_date); ?></h2>
            <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                <thead>
                    <tr>
                        <th>Mã đơn hàng</th>
                        <th>Tổng giá trị</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                        <td><?php echo number_format($order['total_price'], 0, ',', '.'); ?> VNĐ</td>
                        <td>
                            <?php
                            if ($order['tinhtrang'] == 0) {
                                echo 'Chưa xử lý';
                            } else if ($order['tinhtrang'] == 1) {
                                echo 'Đã xử lý';
                            } else if ($order['tinhtrang'] == 2) {
                                echo 'Đã đặt cọc';
                            } else {
                                echo 'Đã hoàn thành';
                            }
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>

            <!-- Bảng thống kê tổng quan theo ngày -->
            <div class="table-container">
                <h2>Chi tiết tổng quan theo ngày</h2>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Ngày</th>
                            <th>Số lượng đơn hàng</th>
                            <th>Tổng doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daily_stats as $row): ?>
                        <tr>
                            <td><?php echo date('d-m-Y', strtotime($row['order_date'])); ?></td>
                            <td><?php echo $row['order_count']; ?></td>
                            <td><?php echo number_format($row['total_revenue'], 0, ',', '.'); ?> VNĐ</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</body>

</html>
