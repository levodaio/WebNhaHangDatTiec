<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'dvnauan');
if ($conn->connect_error) {
    die("Không thể kết nối tới cơ sở dữ liệu: " . $conn->connect_error);
}

// Lấy thông tin từ form
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $dichvu_id = $_POST['dichvu_id'];
    $date_time = $_POST['date_time'];
    $guest_count = $_POST['guest_count'];
    $menu_selection = $_POST['menu_selection'];
    $note = $_POST['note'];

    // Kiểm tra nếu chọn menu tự chọn
    if ($menu_selection == 'customMenu') {
        $custom_menu = json_decode($_POST['custom_menu'], true); // Mảng các món ăn tự chọn
    } else {
        $custom_menu = [];
    }

    // Lấy danh sách món ăn từ dịch vụ và menu đã chọn
    $menuQuery = "SELECT menu_id, menu_name FROM tbl_menu WHERE dichvu_id = $dichvu_id";
    $menuResult = $conn->query($menuQuery);
    $menus = $menuResult->fetch_all(MYSQLI_ASSOC);

    // Lấy các món ăn từ menu đã chọn
    $selected_items = [];
    if ($menu_selection != 'customMenu') {
        $itemQuery = "
            SELECT s.sanpham_id, s.sanpham_name, s.sanpham_gia
            FROM menu_dishes md
            JOIN tbl_sanpham s ON md.sanpham_id = s.sanpham_id
            WHERE md.menu_id = $menu_selection
        ";
        $itemResult = $conn->query($itemQuery);
        $selected_items = $itemResult->fetch_all(MYSQLI_ASSOC);
    }
    
    // Tính tổng tiền
    $total_price = 0;
    foreach ($selected_items as $item) {
        $total_price += $item['sanpham_gia'];
    }
    if (!empty($custom_menu)) {
        foreach ($custom_menu as $item) {
            $total_price += $item['price']; // Giả sử custom_menu chứa giá
        }
    }

    // Hiển thị thông tin xác nhận
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/styles.css">
        <title>Xác nhận đặt hàng</title>
    </head>
    <body>
        <h1>Xác nhận đơn hàng</h1>
        <p><strong>Dịch vụ:</strong> <?= $dichvu_id ?></p>
        <p><strong>Ngày giờ:</strong> <?= $date_time ?></p>
        <p><strong>Số bàn:</strong> <?= $guest_count ?></p>
        <p><strong>Ghi chú:</strong> <?= htmlspecialchars($note) ?></p>

        <h3>Món ăn đã chọn:</h3>
        <ul>
            <?php
            foreach ($selected_items as $item) {
                echo "<li>{$item['sanpham_name']} - " . number_format($item['sanpham_gia'], 0, ',', '.') . " đ</li>";
            }
            foreach ($custom_menu as $item) {
                echo "<li>{$item['name']} - " . number_format($item['price'], 0, ',', '.') . " đ</li>";
            }
            ?>
        </ul>
        <h3><strong>Tổng tiền:</strong> <?= number_format($total_price, 0, ',', '.') ?> đ</h3>

        <form action="xacnhan.php" method="POST">
            <input type="hidden" name="dichvu_id" value="<?= $dichvu_id ?>">
            <input type="hidden" name="total_price" value="<?= $total_price ?>">
            <input type="hidden" name="guest_count" value="<?= $guest_count ?>">
            <input type="hidden" name="menu_selection" value="<?= $menu_selection ?>">
            <input type="hidden" name="note" value="<?= htmlspecialchars($note) ?>">
            <button type="submit" name="confirm_order">Xác nhận đặt hàng</button>
        </form>
    </body>
    </html>
    <?php
} 

// Xử lý khi người dùng xác nhận đặt hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_order'])) {
    $dichvu_id = $_POST['dichvu_id'];
    $date_time = $_POST['date_time'];
    $guest_count = $_POST['guest_count'];
    $menu_selection = $_POST['menu_selection'];
    $note = $_POST['note'];
    $total_price = $_POST['total_price'];

    // Insert đơn hàng vào bảng đặt hàng
    $orderQuery = "INSERT INTO tbl_orders (dichvu_id, date_time, guest_count, total_price, note) 
                   VALUES ($dichvu_id, '$date_time', $guest_count, $total_price, '$note')";
    if ($conn->query($orderQuery)) {
        $order_id = $conn->insert_id;

        // Nếu có menu đã chọn, insert các món ăn vào bảng order_items
        if ($menu_selection != 'customMenu') {
            $itemQuery = "
                SELECT s.sanpham_id
                FROM menu_dishes md
                JOIN tbl_sanpham s ON md.sanpham_id = s.sanpham_id
                WHERE md.menu_id = $menu_selection
            ";
            $itemResult = $conn->query($itemQuery);
            while ($item = $itemResult->fetch_assoc()) {
                $sanpham_id = $item['sanpham_id'];
                $conn->query("INSERT INTO tbl_order_items (order_id, sanpham_id) VALUES ($order_id, $sanpham_id)");
            }
        }

        // Nếu có món ăn tự chọn, insert vào bảng order_items
        if (!empty($custom_menu)) {
            foreach ($custom_menu as $item) {
                $sanpham_id = $item['sanpham_id'];
                $conn->query("INSERT INTO tbl_order_items (order_id, sanpham_id) VALUES ($order_id, $sanpham_id)");
            }
        }

        echo "<p>Đặt hàng thành công! Mã đơn hàng của bạn là: $order_id</p>";
    } else {
        echo "<p>Lỗi khi đặt hàng. Vui lòng thử lại sau.</p>";
    }
}
?>
