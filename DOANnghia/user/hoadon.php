<?php
session_start();
include '../db/connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit;
}

$order_id = $_GET['order_id'] ?? null; // Lấy order_id từ URL

if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    echo "Mã đơn hàng không hợp lệ.";
    exit;
}

$id = $_SESSION['user_id'];

// Kết nối cơ sở dữ liệu
$conn = new mysqli('localhost', 'root', '', 'dvnauan');
if ($conn->connect_error) {
    die("Không thể kết nối tới cơ sở dữ liệu: " . $conn->connect_error);
}

// Lấy thông tin đơn hàng
$stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo "Không tìm thấy đơn hàng hoặc bạn không có quyền xem đơn hàng này.";
    exit;
}
$order = $result->fetch_assoc();

// Lấy chi tiết các sản phẩm trong đơn hàng
$stmt_items = $conn->prepare("
    SELECT 
        oi.sanpham_id, 
        p.sanpham_name AS product_name, 
        p.sanpham_image AS product_img, 
        p.sanpham_gia AS price, 
        oi.quantity 
    FROM order_items oi
    JOIN tbl_sanpham p ON oi.sanpham_id = p.sanpham_id
    WHERE oi.order_id = ?");
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items_result = $stmt_items->get_result();

$order_items = [];
while ($item = $items_result->fetch_assoc()) {
    $order_items[] = [
        'product_name' => $item['product_name'],
        'product_img' => $item['product_img'],
        'quantity' => $item['quantity'],
        'price' => $item['price']
    ];
}
$stmt_items->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa Đơn Đặt Cọc</title>
    <link rel="stylesheet" href="style.css">
    <style>
    /* Basic styling for the invoice */
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f5f5f5;
    }

    .invoice-container {
        width: 50%;
        margin: 40px auto;
        background-color: #fff;
        padding: 30px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
    }

    .invoice-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .invoice-header h1 {
        margin: 0;
        font-size: 35px;
        color: #333;
    }

    .invoice-header p {
        margin: 5px 0;
        font-size: 20px;
        color: #555;
    }

    .invoice-header img {
        width: 150px;
        height: auto;
        margin-bottom: 10px;
    }

    .invoice-header h2 {
        font-size: 28px;
        margin-top: 20px;
        color: #333;
    }

    .invoice-details {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
    }

    .invoice-details .info {
        width: 48%;
    }

    .invoice-details .info h3 {
        font-size: 22px;
        margin-bottom: 10px;
        color: #444;
    }

    .invoice-details .info p {
        margin: 5px 0;
        font-size: 16px;
        color: #666;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
    }

    .table th,
    .table td {
        padding: 12px 15px;
        border: 1px solid #ddd;
        text-align: left;
        font-size: 16px;
    }

    .table th {
        background-color: #f0f0f0;
        font-weight: bold;
    }

    .table td {
        text-align: center;
    }

    .table td:first-child {
        text-align: left;
    }

    .table img {
        width: 50px;
        height: auto;
        border-radius: 5px;
    }

    .total {
        text-align: right;
        font-size: 18px;
        font-weight: bold;
        margin-top: 30px;
    }

    .total p {
        margin: 10px 0;
        font-size: 20px;
    }

    h3 span {
        font-size: 22px;
        color: #f44336;
        font-weight: bold;
    }

    .footer {
        display: flex;
        justify-content: space-between;
        margin-top: 50px;
        font-size: 14px;
        color: #555;
        border-top: 1px solid #ddd;
        padding-top: 20px;
    }

    .footer .trai,
    .footer .phai {
        width: 45%;
    }

    .footer .trai p {
        margin: 5px 0;
        font-size: 16px;
        color: #666;
    }

    .footer .phai {
        text-align: right;
    }

    .footer .phai p {
        margin: 5px 0;
    }

    .footer p {
        font-size: 14px;
        text-align: center;
        margin-top: 10px;
        color: #555;
    }


    /* Add some responsiveness for smaller screens */
    @media screen and (max-width: 768px) {
        .invoice-container {
            width: 90%;
            padding: 15px;
        }

        .invoice-details {
            flex-direction: column;
            align-items: center;
        }

        .invoice-details .info {
            width: 100%;
            margin-bottom: 20px;
        }

        .footer {
            flex-direction: column;
            align-items: center;
        }

        .footer .trai,
        .footer .phai {
            width: 100%;
            text-align: center;
        }

        .table td {
            font-size: 14px;
            padding: 10px;
        }
    }
    </style>
</head>

<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <a href="#" class="nav__logo">
                <img src="/images/2.png" alt="Logo">
            </a>
            <h1>Thu Hồng Service Food</h1>
            <p>Nhà hàng đãi tiệc</p>
        </div>
        <div class="invoice-header">
            <h2>Hóa đơn đặt cọc</h2>
            <p>Đơn hàng #<?php echo htmlspecialchars($order['order_id']); ?></p>
            <p>Ngày tạo: <?php echo date('d/m/Y', strtotime($order['created_at'])); ?></p>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Hình ảnh</th>
                    <th>Tên Sản Phẩm</th>
                    <th>Số Lượng</th>
                    <th>Giá</th>
                    <th>Tổng Tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order_items as $item) { ?>
                <tr>
                    <td>
                        <?php $imagePath = !empty($item['product_img']) ? "/images/{$item['product_img']}" : "images/default.jpg";?>
                            <img src="<?php echo $imagePath; ?>" alt="Hình ảnh">
                    </td>
                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                    <td><?php echo number_format($item['price'], 0, ',', '.'); ?> VND</td>
                    <td><?php echo number_format($item['quantity'] * $item['price'], 0, ',', '.'); ?> VND</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="total">
            <p><strong>Tổng tiền đơn hàng:</strong> <?php echo number_format($order['total_price'], 0, ',', '.'); ?> VND
            </p>
            <p><strong>Tổng tiền đã đặt cọc:</strong> <?php echo number_format($_GET['deposit_amount'], 0, ',', '.'); ?>
                VND</p>
            <h3><strong>Số tiền còn lại:</strong>
                <span id="remaining_amount_display">
                    <?php
                    // Tính số tiền còn lại
                    $deposit_amount = $_GET['deposit_amount'] ?? 0;  // Lấy giá trị tiền đặt cọc từ GET
                    $remaining_amount = $order['total_price'] - $deposit_amount;  // Tính số tiền còn lại
                    echo number_format($remaining_amount, 0, ',', '.');  // Hiển thị số tiền còn lại
                    ?>
                </span> VND
            </h3>
        </div>

        <div class="footer">
            <div class="trai">
                <p>Thông tin ngân hàng <br>
                    Momo <br>
                    Tên tài khoảng: Thân Quốc Tú <br>
                    Số tài khoảng: 0868275267</p>
            </div>
            <div class="phai">
                <p>© Copyright 2024 Thu Hong Food Service<br>
                    All Right Reserved.<br>
                    Design & developed by D&T<br>
                    Digital Marketing DT<br>
                </p>
            </div>
            <div class="back-button">
                <button onclick="goBack()"
                    style="padding: 10px 20px; font-size: 16px; background-color: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer;">
                    Quay lại
                </button>
            </div>
        </div>
    </div>
</body>
<script>
function goBack() {
    window.history.back(); // Quay lại trang trước đó trong lịch sử trình duyệt
}
</script>

</html>