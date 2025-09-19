<?php
session_start();
include '../db/connect.php';

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php"); // Chuyển hướng đến trang đăng nhập
    exit;
}

$id = $_SESSION['user_id'];

// Kết nối cơ sở dữ liệu với mysqli và thiết lập charset
$conn = new mysqli('localhost', 'root', '', 'dvnauan');
if ($conn->connect_error) {
    die("Không thể kết nối tới cơ sở dữ liệu: " . $conn->connect_error);
}

// Lấy thông tin người dùng
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo "Không tìm thấy người dùng.";
    exit;
}
$user = $result->fetch_assoc();
$stmt->close();

// Xử lý cập nhật thông tin người dùng
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy và lọc dữ liệu từ form
    $username = trim($_POST['username'] ?? '');
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $gender = $_POST['gender'] ?? 'other';
    $dob = $_POST['dob'] ?? null;

    // Kiểm tra và xác thực giá trị của gender
    $allowed_genders = ['male', 'female', 'other'];
    if (!in_array($gender, $allowed_genders)) {
        $gender = 'other';
    }

    // Kiểm tra nếu dob rỗng thì đặt thành NULL
    $dob = empty($dob) ? null : $dob;

    // Cập nhật thông tin vào cơ sở dữ liệu
    $stmt = $conn->prepare("UPDATE users SET username=?, fullname=?, email=?, phone=?, gender=?, dob=? WHERE id=?");
    $stmt->bind_param("ssssssi", $username, $fullname, $email, $phone, $gender, $dob, $id);

    if ($stmt->execute()) {
        $_SESSION['fullname'] = $fullname;
        // Lấy lại thông tin mới từ cơ sở dữ liệu
        $stmt->close();
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $success_message = "Cập nhật thành công!";
    } else {
        $error_message = "Lỗi: " . $stmt->error;
    }

    $stmt->close();
}

// Lấy lịch sử mua hàng (các đơn đã duyệt)
$orders = [];
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

$stmt->close();
$conn->close();

include "../pages/header.php";
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông Tin Người Dùng - The Wine Of World</title>
    <link rel="stylesheet" href="/css/profile.css">
   

</head>

<body>
    <main>
        <div class="profile-container">
            <div class="profile-menu">
                <ul><li id="account-info-btn" class="active">Thông Tin Tài Khoản</li>
                    <li id="order-history-btn">Lịch Sử Mua Hàng</li>
                </ul>
            </div>

            <div class="profile-content">
                <!-- Thông tin tài khoản -->
                <div id="account-info" class="profile-section active">
                    <h2>Thông Tin Tài Khoản</h2>
                    <?php if (isset($success_message)) { ?>
                        <p style="color:green;"><?php echo $success_message; ?></p>
                    <?php } ?>
                    <?php if (isset($error_message)) { ?>
                        <p style="color:red;"><?php echo $error_message; ?></p>
                    <?php } ?>
                    <form action="" method="POST">
                        <div>
                            <label for="username">Tên đăng nhập:</label>
                            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        </div>
                        <div>
                            <label for="fullname">Họ và tên:</label>
                            <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                        </div>
                        <div>
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div>
                            <label for="phone">Số điện thoại:</label>
                            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
                        </div>
                        <div>
                            <label for="gender">Giới tính:</label>
                            <select id="gender" name="gender">
                                <option value="male" <?php echo ($user['gender'] === 'male') ? 'selected' : ''; ?>>Nam</option>
                                <option value="female" <?php echo ($user['gender'] === 'female') ? 'selected' : ''; ?>>Nữ</option>
                                <option value="other" <?php echo ($user['gender'] === 'other') ? 'selected' : ''; ?>>Khác</option>
                            </select>
                        </div>
                        <div>
                            <label for="dob">Ngày sinh:</label>
                            <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($user['dob']); ?>">
                        </div>
                        <div>
                            <button type="submit">Cập Nhật Thông Tin</button>
                        </div>
                    </form>
                </div>
                <!-- Lịch sử mua hàng -->
                <div id="order-history" class="profile-section">
                    <h2>Lịch Sử Mua Hàng</h2>
                    <?php if (count($orders) > 0) { ?>
                        <table border="1" cellpadding="10" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Mã Đơn Hàng</th>
                                    <th>Ngày Đặt</th>
                                    <th>Tổng Tiền</th>
                                    <th>Trạng Thái</th>
                                    <th>Chi Tiết</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($orders as $order) { ?>
        <tr>
            <td><?php echo htmlspecialchars($order['order_id'] ? $order['order_id'] : 'Không có dữ liệu'); ?></td>
            <td><?php echo htmlspecialchars($order['order_date']); ?></td>
            <td><?php echo number_format($order['total_price'], 0, ',', '.'); ?> VND</td>
            <td>
                <?php if($order['tinhtrang'] == 0){
                                echo 'Chưa xử lý';
                            } else if($order['tinhtrang'] == 1){
                                echo 'Đã xử lý';
                            }else if($order['tinhtrang'] == 2){
                                echo 'Đã đặt cọc';
                            }else{
                                echo 'Đã hoàn thành';
                            } ?>
            </td>
            <td><a href="order_detail.php?order_id=<?php echo $order['order_id']; ?>">Xem</a></td>
        </tr>
    <?php } ?>

                            </tbody>
                        </table>
                    <?php } else { ?>
                        <p>Bạn chưa có đơn hàng nào .</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </main>

    <script>
        const accountInfoBtn = document.getElementById('account-info-btn');
        const orderHistoryBtn = document.getElementById('order-history-btn');
        const accountInfo = document.getElementById('account-info');
        const orderHistory = document.getElementById('order-history');

        accountInfoBtn.addEventListener('click', () => {
            accountInfo.style.display = 'block';
            orderHistory.style.display = 'none';
            accountInfoBtn.classList.add('active');
            orderHistoryBtn.classList.remove('active');
        });

        orderHistoryBtn.addEventListener('click', () => {
            accountInfo.style.display = 'none';
            orderHistory.style.display = 'block';
            orderHistoryBtn.classList.add('active');
            accountInfoBtn.classList.remove('active');
        });

        // Khởi tạo trạng thái ban đầu
        document.addEventListener('DOMContentLoaded', () => {
            accountInfo.style.display = 'block';
            orderHistory.style.display = 'none';
        });
    </script>
</body>

</html>

<?php
include "../pages/footer.php";
?>