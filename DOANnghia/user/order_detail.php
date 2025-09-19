<?php
session_start();
include '../db/connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php"); // Chuyển hướng đến trang đăng nhập nếu chưa đăng nhập
    exit;
}

$order_id = $_GET['order_id'] ?? null; // Lấy order_id từ URL

if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    echo "Mã đơn hàng không hợp lệ.";
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // Lấy thông tin đơn hàng
    $stmt_order = $pdo->prepare("SELECT * FROM orders WHERE order_id = :order_id AND user_id = :user_id");
    $stmt_order->execute(['order_id' => $order_id, 'user_id' => $user_id]);
    $order = $stmt_order->fetch();

    if (!$order) {
        echo "Không tìm thấy đơn hàng hoặc bạn không có quyền xem đơn hàng này.";
        exit;
    }

    // Tính số ngày kể từ ngày duyệt đơn hàng
    $order_date = new DateTime($order['ngay_duyet']);
    $current_date = new DateTime();
    $interval = $current_date->diff($order_date);
    $days_since_order = $interval->days;

    // Kiểm tra nếu quá hạn 7 ngày và trạng thái là "Chưa xử lý"
    if ($days_since_order > 7 && $order['tinhtrang'] == 1) {
        $stmt_update = $pdo->prepare("UPDATE orders SET tinhtrang = 4 WHERE order_id = :order_id");
        $stmt_update->execute(['order_id' => $order_id]);
        $order['tinhtrang'] = 4; // Cập nhật trạng thái trong bộ nhớ để hiển thị
    }

    // Xử lý khi người dùng nhấn nút "Đặt Cọc"
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $deposit_percentage = $_POST['deposit_percentage'] ?? 0;
        $deposit_amount = $_POST['deposit_amount'] ?? 0;

        // Cập nhật trạng thái của đơn hàng thành "2" (Đã đặt cọc)
        $stmt_deposit = $pdo->prepare("UPDATE orders SET tinhtrang = 2 WHERE order_id = :order_id");
        if ($stmt_deposit->execute(['order_id' => $order_id])) {
            $success_message = "Đơn hàng đã được đặt cọc thành công!";
            $order['tinhtrang'] = 2; // Cập nhật trạng thái trong bộ nhớ để hiển thị
            // Chuyển hướng đến trang hóa đơn
            header("Location: hoadon.php?order_id=" . $order_id . "&deposit_amount=" . $deposit_amount);
            exit;
        } else {
            $error_message = "Có lỗi xảy ra khi cập nhật trạng thái đơn hàng.";
        }
    }

    // Lấy chi tiết các sản phẩm trong đơn hàng
    $stmt_items = $pdo->prepare("
        SELECT 
            oi.sanpham_id, 
            p.sanpham_name AS product_name, 
            p.sanpham_image AS product_img, 
            p.sanpham_gia AS price, 
            oi.quantity 
        FROM order_items oi
        JOIN tbl_sanpham p ON oi.sanpham_id = p.sanpham_id
        WHERE oi.order_id = :order_id
    ");
    $stmt_items->execute(['order_id' => $order_id]);
    $order_items = $stmt_items->fetchAll();
} catch (PDOException $e) {
    echo "Lỗi hệ thống: " . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi Tiết Đơn Hàng</title>
    <!-- <link rel="stylesheet" href="/css/style.css"> -->
    <style>
    /* Tổng thể cho trang */
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f9f9f9;
        color: #333;
        line-height: 1.6;
        margin: 0;
        padding: 0;
    }

    /* Main container */
    main {
        max-width: 95%;
        margin: 30px auto;
        padding-top: 120px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Chi tiết đơn hàng */
    .order-detail-container {
        margin-bottom: 30px;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 10px;
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .order-detail-container h2 {
        font-size: 24px;
        font-weight: bold;
        color: #d98a17;
        margin-bottom: 20px;
        text-align: center;
    }

    .order-info {
        margin-bottom: 20px;
        padding: 15px;
        border: 1px solid #eee;
        border-radius: 10px;
        background-color: #fafafa;
    }

    .order-info p {
        margin: 10px 0;
        font-size: 16px;
    }

    .order-info strong {
        font-weight: bold;
        color: #444;
    }

    /* Form đặt cọc */
    .deposit-container {
        padding: 20px;
        margin: 20px 0;
        border: 1px solid #ddd;
        border-radius: 10px;
        background-color: #fefefe;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .deposit-container h3 {
        font-size: 22px;
        font-weight: bold;
        color: #d98a17;
        text-align: center;
        margin-bottom: 20px;
    }

    .deposit-container p {
        font-size: 16px;
        margin-bottom: 15px;
    }

    .deposit-container select,
    .deposit-container input[type="text"],
    .deposit-container input[type="number"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
    }

    .deposit-container button {
        width: 30%;
        padding: 12px;
        font-size: 16px;
        font-weight: bold;
        color: #fff;
        background-color: #d98a17;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .deposit-container button:hover {
        background-color: #FFA726;
    }

    /* Danh sách sản phẩm */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        overflow: hidden;
    }

    table th,
    table td {
        padding: 15px;
        text-align: center;
        border: 1px solid #ddd;
        font-size: 16px;
    }

    table th {
        background-color: #d98a17;
        color: #fff;
        text-transform: uppercase;
    }

    table td img {
        display: block;
        margin: 0 auto;
        max-width: 60px;
        max-height: 60px;
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    table td {
        background-color: #f9f9f9;
    }

    table td strong {
        color: #d98a17;
        font-size: 16px;
    }

    table tbody tr:hover {
        background-color: #f1f1f1;
    }

    /* Nút quay lại */
    button{
        background-color: #444;
    }
    button a {
        text-decoration: none;
        color: #fff;
        font-weight: bold;
    }

    button a:hover {
        color: #d98a17;
    }

    /* Responsive Design */
    @media screen and (max-width: 768px) {
        main {
            padding: 10px;
        }

        .order-detail-container,
        .deposit-container {
            padding: 15px;
        }

        table th,
        table td {
            font-size: 14px;
            padding: 10px;
        }

        .deposit-container select,
        .deposit-container input[type="text"],
        .deposit-container input[type="number"],
        .deposit-container button {
            font-size: 14px;
            padding: 8px;
        }
    }
    </style>

</head>

<body>
    <main>
    <?php include("../pages/header.php"); ?>

        <div class="order-detail-container">
            <h2>Chi tiết đơn hàng #<?php echo htmlspecialchars($order['order_id']); ?></h2>

            <!-- Khung thông tin đơn hàng -->
            <div class="order-info">
                <p><strong>Ngày đặt:</strong> <?php echo htmlspecialchars($order['order_date']); ?></p>
                <p><strong>Tổng tiền:</strong> <?php echo number_format($order['total_price'], 0, ',', '.'); ?> VND</p>
                <p><strong>Trạng thái:</strong> <?php if($order['tinhtrang'] == 0){
                                echo 'Chưa xử lý';
                            } else if($order['tinhtrang'] == 1){
                                echo 'Đã xử lý';
                            }else if($order['tinhtrang'] == 2){
                                echo 'Đã đặt cọc';
                            }else{
                                echo 'Đã hoàn thành';
                            } ?>
                </p>
            </div>
            <!-- Đặt cọc -->
            <!-- Hiển thị thông báo nếu có -->
            <?php if (isset($success_message)): ?>
            <p style="color: green; font-weight: bold;"><?php echo $success_message; ?></p>
            <?php elseif (isset($error_message)): ?>
            <p style="color: red; font-weight: bold;"><?php echo $error_message; ?></p>
            <?php endif; ?>

            <!-- Kiểm tra trạng thái đặt cọc -->
            <?php if ($order['tinhtrang'] == 0): ?>
            <p style="color: red; font-weight: bold;">Đơn hàng chưa xử lý, không thể đặt cọc.</p>
            <?php elseif ($order['tinhtrang'] == 1): ?>
            <?php if ($days_since_order <= 7): ?>
            <div class="deposit-container">
                <h3>Đặt cọc cho đơn hàng #<?php echo htmlspecialchars($order_id); ?></h3>
                <form method="POST">
                    <p><strong>Tổng tiền:</strong> <?php echo number_format($order['total_price'], 0, ',', '.'); ?> VND
                    </p>
                    <p><strong>Số ngày còn lại để đặt cọc:</strong> <?php echo 7 - $days_since_order; ?> ngày</p>
                    <label for="deposit_percentage">Tỷ lệ đặt cọc (%):</label>
                    <select id="deposit_percentage" name="deposit_percentage" onchange="updateDeposit()">
                        <option value="30">Đặt cọc 30%</option>
                        <option value="40">Đặt cọc 40%</option>
                        <option value="50">Đặt cọc 50%</option>
                        <option value="60">Đặt cọc 60%</option>
                        <option value="100">100% (Thanh toán toàn bộ)</option>
                    </select>
                    <!-- Phần chọn phương thức thanh toán -->
                    <label for="payment_method">Phương thức thanh toán:</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="momo">MoMo</option>
                    </select>
                    <div>
                        <img src="../images/Mono.jpg" alt="Mô tả ảnh" style="max-width: 200px; margin-bottom: 20px;">
                    </div>
                    <p><strong>Số tiền đặt cọc:</strong> <span id="deposit_amount_display"><?php echo isset($_GET['deposit_amount']) ? number_format($_GET['deposit_amount'], 0, ',', '.') : '0'; ?> VND</span></p>
                    <p><strong>Số tiền còn lại:</strong> <span
                            id="remaining_amount_display"><?php echo number_format($order['total_price'], 0, ',', '.'); ?></span>
                        VND</p>
                    <input type="hidden" id="deposit_amount" name="deposit_amount">
                    <input type="hidden" id="remaining_amount" name="remaining_amount">
                    <button type="submit">Đặt Cọc</button>
                </form>
            </div>
            <?php else: ?>
            <p style="color: red; font-weight: bold;">Đơn hàng đã quá hạn đặt cọc và bị hủy.</p>
            <?php endif; ?>
            <?php elseif ($order['tinhtrang'] == 2): ?>
            <p style="color: green; font-weight: bold;">Đơn hàng đã được đặt cọc.</p>
            <?php elseif ($order['tinhtrang'] == 3): ?>
            <p style="color: green; font-weight: bold;">Đơn hàng đã hoàn thành.</p>
            <?php elseif ($order['tinhtrang'] == 4): ?>
            <p style="color: red; font-weight: bold;">Đơn hàng đã bị hủy do quá hạn đặt cọc.</p>
            <?php endif; ?>


            <h3>Danh sách sản phẩm</h3>
            <?php if (count($order_items) > 0) { ?>
            <table>
                <thead>
                    <tr>
                        <th>Hình Sản Phẩm</th>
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
                            <img src="/admin/uploads/<?php echo htmlspecialchars($item['product_img']); ?>"
                                alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                        </td>
                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                        <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                        <td><?php echo number_format($item['price'], 0, ',', '.'); ?> VND</td>
                        <td><?php echo number_format($item['quantity'] * $item['price'], 0, ',', '.'); ?> VND</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <?php } else { ?>
            <p>Không có sản phẩm trong đơn hàng.</p>
            <?php } ?>

            <div class="back-button">
                <button onclick="goBack()" style="padding: 10px 20px; font-size: 16px; background-color: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer;">
                    Quay lại
                </button>
            </div>
        </div>
    </main>

</body>

<script>

function goBack() {
    window.history.back(); // Quay lại trang trước đó trong lịch sử trình duyệt
}
// JavaScript để tính số tiền đặt cọc và số tiền còn lại
function updateDeposit() {
    const totalPrice = <?php echo $order['total_price']; ?>;
    const percentage = document.getElementById('deposit_percentage').value;
    const depositAmount = Math.round(totalPrice * (percentage / 100));
    const remainingAmount = totalPrice - depositAmount;

    // Hiển thị số tiền đặt cọc và còn lại
    document.getElementById('deposit_amount_display').innerText = depositAmount.toLocaleString();
    document.getElementById('remaining_amount_display').innerText = remainingAmount.toLocaleString();

    // Gán giá trị cho các input hidden
    document.getElementById('deposit_amount').value = depositAmount;
    document.getElementById('remaining_amount').value = remainingAmount;
}

// Gọi hàm tính toán ngay từ đầu với giá trị mặc định
updateDeposit();
</script>

</html>
<?php
include "../pages/footer.php";
?>