<?php
include('../db/connect.php');
?>

<?php
// Xử lý tìm kiếm đơn hàng theo mã
if (isset($_GET['search_order_id']) && !empty($_GET['search_order_id'])) {
    $search_order_id = htmlspecialchars($_GET['search_order_id']);

    // Truy vấn tìm kiếm đơn hàng theo mã
    $stmt_chitiet = $pdo->prepare("SELECT * FROM orders INNER JOIN tbl_dichvu ON orders.service_id = tbl_dichvu.dichvu_id INNER JOIN users ON users.id = orders.user_id WHERE orders.order_id LIKE :search_order_id ORDER BY orders.order_id DESC");
    $stmt_chitiet->execute(['search_order_id' => "%$search_order_id%"]);
    $orders = $stmt_chitiet->fetchAll();
} else {
    // Truy vấn tất cả đơn hàng nếu không tìm kiếm
    $stmt_chitiet = $pdo->query("SELECT * FROM orders INNER JOIN tbl_dichvu ON orders.service_id = tbl_dichvu.dichvu_id INNER JOIN users ON users.id = orders.user_id ORDER BY orders.order_id DESC");
    $orders = $stmt_chitiet->fetchAll();
}

// Cập nhật trạng thái đơn hàng và lưu ngày duyệt
if (isset($_POST['capnhatdonhang'])) {
    $xuly = $_POST['xuly'];
    $mahang = $_GET['mahang'];  // Lấy mã đơn hàng từ URL

    // Lấy thời gian hiện tại để lưu vào trường ngay_duyet
    $ngay_duyet = ($xuly == 1) ? date('Y-m-d H:i:s') : null;  // Chỉ lưu ngày duyệt khi trạng thái là "Đã xử lý"

    // Cập nhật trạng thái đơn hàng và ngày duyệt
    $stmt_update_donhang = $pdo->prepare("UPDATE orders SET tinhtrang = :xuly, ngay_duyet = :ngay_duyet WHERE mahang = :mahang");
    $result = $stmt_update_donhang->execute([
        'xuly' => $xuly,
        'ngay_duyet' => $ngay_duyet,
        'mahang' => $mahang
    ]);

    if ($result) {
        header('Location:donhang.php');
    } else {
        echo "Cập nhật không thành công!";
    }
}

// Thêm danh mục
if (isset($_POST['themdanhmuc'])) {
    $tendanhmuc = $_POST['danhmuc'];
    $stmt_insert_danhmuc = $pdo->prepare("INSERT INTO tbl_danhmuc (danhmuc_name) VALUES (:danhmuc_name)");
    $stmt_insert_danhmuc->execute(['danhmuc_name' => $tendanhmuc]);
}

// Xử lý xóa đơn hàng
if (isset($_GET['xoadonhang'])) {
    $mahang = htmlspecialchars($_GET['xoadonhang']);

    // Truy vấn xóa đơn hàng theo mã
    $stmt_delete = $pdo->prepare("DELETE FROM orders WHERE mahang = :mahang");
    $result = $stmt_delete->execute(['mahang' => $mahang]);

    if ($result) {
        header('Location:donhang.php');
    } else {
        echo "<script>alert('Xóa đơn hàng thất bại!');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Welcome Admin</title>
    <link href="../css/admin.css" rel="stylesheet" type="text/css" media="all" />
</head>

<body>
    <section class="admin-content">
        <?php
            include("headerAdmin.php");
        ?>
        <div class="admin-content-right">
            <h1>Tìm kiếm Đơn hàng</h1>

            <div class="col-md-12"> 
                    <?php
                    if (isset($_GET['quanly']) && $_GET['quanly'] == 'xemdonhang' && isset($_GET['mahang'])) {
                        $mahang = htmlspecialchars($_GET['mahang']);
                    
                        // Truy vấn chi tiết đơn hàng với mã đơn hàng (mahang) đã được gửi từ URL
                        $stmt_chitiet = $pdo->prepare(
                        "SELECT * 
                        FROM orders
                        INNER JOIN tbl_dichvu ON orders.service_id = tbl_dichvu.dichvu_id
                        INNER JOIN users ON users.id = orders.user_id
                        INNER JOIN tbl_menu ON orders.menu_id = tbl_menu.menu_id
                        WHERE orders.mahang = :mahang
                        ORDER BY orders.order_id DESC;"
                        );
                        $stmt_chitiet->execute(['mahang' => $mahang]);
                        $donhang_details = $stmt_chitiet->fetchAll();
                    ?>
                    
                    <p>Xem chi tiết đơn hàng</p>
                    <form action="" method="POST">
                        <table class="table table-bordered">
                            <tr>
                                <th>Thứ tự</th>
                                <th>Tên khách hàng</th>
                                <th>Loại dịch vụ</th>
                                <th>Mã đơn hàng</th>
                                <th>Tên thực đơn</th>
                                <th>Món ăn</th>
                                <th>Ngày đặt</th>
                            </tr>
                            <?php
                            $i = 0;
                            foreach ($donhang_details as $row_donhang) { 
                                $i++;
                                $menu_id = $row_donhang['menu_id'];
                                // Lấy danh sách món ăn
                                $stmt_menu_dishes = $pdo->prepare(
                                    "SELECT tbl_sanpham.sanpham_name, tbl_sanpham.sanpham_gia 
                                    FROM menu_dishes 
                                    JOIN tbl_sanpham ON menu_dishes.sanpham_id = tbl_sanpham.sanpham_id 
                                    WHERE menu_dishes.menu_id = :menu_id"
                                );
                                $stmt_menu_dishes->execute(['menu_id' => $menu_id]);
                                $menu_dishes = $stmt_menu_dishes->fetchAll();
                            ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo htmlspecialchars($row_donhang['username']); ?></td>
                                <td><?php echo htmlspecialchars($row_donhang['dichvu_name']); ?></td>
                                <td><?php echo htmlspecialchars($row_donhang['order_id']); ?></td>
                                <td><?php echo htmlspecialchars($row_donhang['menu_name']); ?></td>
                                <td>
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>Tên món ăn</th>
                                            <th>Giá</th>
                                        </tr>
                                        <?php
                                        foreach ($menu_dishes as $dish) {
                                            echo '<tr>';
                                            echo '<td>' . htmlspecialchars($dish['sanpham_name']) . '</td>';
                                            echo '<td>' . number_format($dish['sanpham_gia'], 0, ',', '.') . ' vnđ</td>';
                                            echo '</tr>';
                                        }
                                        ?>
                                    </table>
                                </td>
                                <td><?php echo htmlspecialchars($row_donhang['created_at']); ?></td>
                                <input type="hidden" name="mahang_xuly"
                                    value="<?php echo $row_donhang['mahang']; ?>">
                            </tr>
                            <?php
                            } 
                            ?>
                        </table>

                        <select class="form-control" name="xuly">
                            <option value="3">Đã hoàn thành</option>
                            <option value="2">Đã đặt cọc</option>
                            <option value="1">Đã xử lý</option>
                            <option value="0">Chưa xử lý</option>
                        </select><br>

                        <input type="submit" value="Cập nhật đơn hàng" name="capnhatdonhang"
                            class="btn btn-success">
                    </form>
                    
                    <?php
                    }
                    ?>
                </div>
                <!-- Form tìm kiếm -->
                <form method="GET" action="" style="margin-bottom: 20px;">
                    <label for="search_order_id">Tìm kiếm mã đơn hàng:</label>
                    <input type="text" id="search_order_id" name="search_order_id" placeholder="Nhập mã đơn hàng">
                    <button type="submit">Tìm kiếm</button>
                </form>
                <!-- Hiển thị kết quả -->
            <table class="table table-bordered">
                <tr>
                    <th>Thứ tự</th>
                    <th>Mã đơn hàng</th>
                    <th>Tên khách hàng</th>
                    <th>Loại dịch vụ</th>
                    <th>Ngày đặt</th>
                    <th>Trạng thái</th>
                    <th>Quản lý</th>
                </tr>
                <?php
                $i = 0;
                foreach ($orders as $row_donhang) {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo htmlspecialchars($row_donhang['order_id']); ?></td>
                    <td><?php echo htmlspecialchars($row_donhang['username']); ?></td>
                    <td><?php echo htmlspecialchars($row_donhang['dichvu_name']); ?></td>
                    <td><?php echo htmlspecialchars($row_donhang['order_date']); ?></td>
                    <td>
                        <?php
                        if ($row_donhang['tinhtrang'] == 0) {
                            echo 'Chưa xử lý';
                        } else if ($row_donhang['tinhtrang'] == 1) {
                            echo 'Đã xử lý';
                        } else if ($row_donhang['tinhtrang'] == 2) {
                            echo 'Đã đặt cọc';
                        } else {
                            echo 'Đã hoàn thành';
                        }
                        ?>
                    </td>
                    <td>
                        <a href="?xoadonhang=<?php echo htmlspecialchars($row_donhang['mahang']); ?>">Xóa</a> ||
                        <a href="?quanly=xemdonhang&mahang=<?php echo htmlspecialchars($row_donhang['mahang']); ?>">Duyệt</a>
                    </td>
                </tr>
                <?php
                }
                ?>
            </table>
        </div>
    </section>
</body>

</html>
