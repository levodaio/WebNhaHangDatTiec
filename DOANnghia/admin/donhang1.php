<?php
include('../db/connect_pdo.php');

if (!$con) {
    die("Kết nối cơ sở dữ liệu thất bại.");
}
// Xử lý tìm kiếm đơn hàng theo mã
if (isset($_GET['search_order_id']) && !empty($_GET['search_order_id'])) {
    $search_order_id = htmlspecialchars(trim($_GET['search_order_id']));

    // Truy vấn tìm kiếm đơn hàng theo mã
    $sql_chitiet = $con->prepare("SELECT * FROM orders 
        INNER JOIN tbl_dichvu ON orders.service_id = tbl_dichvu.dichvu_id 
        INNER JOIN users ON users.id = orders.user_id 
        WHERE orders.order_id LIKE ? 
        ORDER BY orders.order_id DESC");
    $search_param = "%$search_order_id%";
    $sql_chitiet->execute([$search_param]);
} else {
    // Truy vấn tất cả đơn hàng nếu không tìm kiếm
    $sql_chitiet = $con->query("SELECT * FROM orders 
        INNER JOIN tbl_dichvu ON orders.service_id = tbl_dichvu.dichvu_id 
        INNER JOIN users ON users.id = orders.user_id 
        ORDER BY orders.order_id DESC");
}
function formatDate($date) {
    return date('d-m-Y', strtotime($date));
}

// Cập nhật trạng thái đơn hàng và lưu ngày duyệt
if (isset($_POST['capnhatdonhang'])) {
    $xuly = $_POST['xuly'];
    $mahang = $_GET['mahang']; // Lấy mã đơn hàng từ URL

    // Lấy thời gian hiện tại để lưu vào trường ngay_duyet
    $ngay_duyet = ($xuly == 1) ? date('Y-m-d H:i:s') : null; // Chỉ lưu ngày duyệt khi trạng thái là "Đã xử lý"

    // Cập nhật trạng thái đơn hàng và ngày duyệt
    $sql_update_donhang = $con->prepare("UPDATE orders SET tinhtrang = ?, ngay_duyet = ? WHERE mahang = ?");
    $update_success = $sql_update_donhang->execute([$xuly, $ngay_duyet, $mahang]);

    if ($update_success) {
        header('Location:donhang1.php');
    } else {
        echo "Cập nhật không thành công!";
    }
}

// Thêm danh mục
if (isset($_POST['themdanhmuc'])) {
    $tendanhmuc = $_POST['danhmuc'];
    $sql_insert = $con->prepare("INSERT INTO tbl_danhmuc(danhmuc_name) VALUES (?)");
    $sql_insert->execute([$tendanhmuc]);
}

// Xử lý xóa đơn hàng
if (isset($_GET['xoadonhang'])) {
    $mahang = $_GET['xoadonhang'];

    // Truy vấn xóa đơn hàng theo mã
    $sql_delete = $con->prepare("DELETE FROM orders WHERE mahang = ?");
    $delete_success = $sql_delete->execute([$mahang]);

    if ($delete_success) {
        header('Location:donhang1.php');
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <section class="admin-content">
        <?php include("headerAdmin.php"); ?>

        <div class="admin-content-right">
            <?php
                if (isset($_GET['quanly']) && $_GET['quanly'] == 'xemdonhang' && isset($_GET['mahang'])) {
                    $mahang = htmlspecialchars($_GET['mahang']);
                    
                    // Truy vấn chi tiết đơn hàng với mã đơn hàng (mahang) đã được gửi từ URL
                    $sql_chitiet = $con->prepare("SELECT * 
                        FROM orders
                        INNER JOIN tbl_dichvu ON orders.service_id = tbl_dichvu.dichvu_id
                        INNER JOIN users ON users.id = orders.user_id
                        INNER JOIN tbl_menu ON orders.menu_id = tbl_menu.menu_id
                        WHERE orders.mahang = ?");
                    $sql_chitiet->execute([$mahang]);
                    $orderDetails = $sql_chitiet->fetchAll(PDO::FETCH_ASSOC);

                    if (!$orderDetails) {
                        echo "<p>Không tìm thấy đơn hàng chi tiết.</p>";
                    } else {
            ?>

            <p><strong>Chi tiết đơn hàng</strong></p>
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
                        foreach ($orderDetails as $row_donhang) {
                            $i++;
                            $menu_id = $row_donhang['menu_id'];

                            // Lấy danh sách món ăn
                            $sql_menu_dishes = $con->prepare("SELECT tbl_sanpham.sanpham_name, tbl_sanpham.sanpham_gia 
                                FROM menu_dishes 
                                JOIN tbl_sanpham ON menu_dishes.sanpham_id = tbl_sanpham.sanpham_id 
                                WHERE menu_dishes.menu_id = ?");
                            $sql_menu_dishes->execute([$menu_id]);
                            $menuDishes = $sql_menu_dishes->fetchAll(PDO::FETCH_ASSOC);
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
                                    foreach ($menuDishes as $dish) {
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($dish['sanpham_name']) . '</td>';
                                        echo '<td>' . number_format($dish['sanpham_gia'], 0, ',', '.') . ' vnđ</td>';
                                        echo '</tr>';
                                    }
                                ?>
                            </table>
                        </td>
                        <td><?php echo formatDate($row_donhang['created_at']); ?></td>
                        <input type="hidden" name="mahang_xuly" value="<?php echo htmlspecialchars($row_donhang['mahang']); ?>">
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

                <input type="submit" value="Cập nhật đơn hàng" name="capnhatdonhang" class="btn btn-success">
            </form>

            <?php
                    }
                }
            ?>
            <h1>Tìm kiếm đơn hàng</h1>

            <!-- Form tìm kiếm -->
            <form method="GET" action="" style="margin-bottom: 20px;">
                <label for="search_order_id">Tìm kiếm mã đơn hàng:</label>
                <input type="text" id="search_order_id" name="search_order_id" placeholder="Nhập mã đơn hàng">
                <button type="submit" class="search-button">Tìm kiếm</button>
            </form>
            <?php if (isset($_GET['search_order_id']) && !empty($_GET['search_order_id'])): ?>
            <form method="GET" action="" style="margin-bottom: 20px;">
                <button type="submit" class="search-button">Quay lại</button>
            </form>
            <?php endif; ?>

            <!-- Hiển thị kết quả -->
            <h1>Danh sách đơn hàng</h1>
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
                if ($sql_chitiet->rowCount() > 0) {
                    while ($row_donhang = $sql_chitiet->fetch(PDO::FETCH_ASSOC)) {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo htmlspecialchars($row_donhang['order_id']); ?></td>
                    <td><?php echo htmlspecialchars($row_donhang['username']); ?></td>
                    <td><?php echo htmlspecialchars($row_donhang['dichvu_name']); ?></td>
                    <td><?php echo formatDate($row_donhang['order_date']); ?></td>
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
                        <a href="javascript:void(0);"
                            onclick="confirmDelete('<?php echo htmlspecialchars($row_donhang['mahang']); ?>')">Xóa</a>
                        ||
                        <a
                            href="?quanly=xemdonhang&mahang=<?php echo htmlspecialchars($row_donhang['mahang']); ?>">Duyệt</a>
                    </td>
                </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='7'>Không tìm thấy dữ liệu.</td></tr>";
                }
                ?>
            </table>
        </div>
    </section>
</body>
<script>
function confirmDelete(mahang) {
    Swal.fire({
        title: 'Xác nhận xóa?',
        text: "Bạn có chắc chắn muốn xóa đơn hàng này? Hành động không thể hoàn tác!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ffa726',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Xóa',
        cancelButtonText: 'Hủy',
        width: '350px',
        background: '#343a40',
        color: '#fff',
        customClass: {
            popup: 'swal-small-popup',
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "?xoadonhang=" + mahang;
        }
    });
}
</script>

</html>
