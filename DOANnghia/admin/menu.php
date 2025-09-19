<?php
include('../db/connect.php');

// Xử lý xóa thực đơn
if (isset($_GET['delete_menu_id'])) {
    $menu_id = $_GET['delete_menu_id'];
    $stmt = $pdo->prepare("DELETE FROM menu_dishes WHERE menu_id = :menu_id");
    $stmt->execute(['menu_id' => $menu_id]);
    $stmt = $pdo->prepare("DELETE FROM tbl_menu WHERE menu_id = :menu_id");
    $stmt->execute(['menu_id' => $menu_id]);
}

// Xử lý thêm mới thực đơn
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['menu_id'])) {
    $menu_name = $_POST['menu_name'];
    $menu_mota = $_POST['menu_mota'];
    $dichvu_id = $_POST['dichvu_id'];

    $stmt = $pdo->prepare("INSERT INTO tbl_menu (menu_name, menu_mota, dichvu_id, is_temporary) VALUES (:menu_name, :menu_mota, :dichvu_id, 0)");
    $stmt->execute([
        'menu_name' => $menu_name,
        'menu_mota' => $menu_mota,
        'dichvu_id' => $dichvu_id
    ]);
    $menu_id = $pdo->lastInsertId();

    if (isset($_POST['selected_dishes'])) {
        foreach ($_POST['selected_dishes'] as $sanpham_id) {
            $stmt = $pdo->prepare("INSERT INTO menu_dishes (menu_id, sanpham_id) VALUES (:menu_id, :sanpham_id)");
            $stmt->execute(['menu_id' => $menu_id, 'sanpham_id' => $sanpham_id]);
        }
    }
}

// Xử lý cập nhật thực đơn
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['menu_id'])) {
    $menu_id = $_POST['menu_id'];
    $menu_name = $_POST['menu_name'];
    $menu_mota = $_POST['menu_mota'];
    $dichvu_id = $_POST['dichvu_id'];

    $stmt = $pdo->prepare("UPDATE tbl_menu SET menu_name = :menu_name, menu_mota = :menu_mota, dichvu_id = :dichvu_id WHERE menu_id = :menu_id");
    $stmt->execute([
        'menu_name' => $menu_name,
        'menu_mota' => $menu_mota,
        'dichvu_id' => $dichvu_id,
        'menu_id' => $menu_id
    ]);

    $stmt = $pdo->prepare("DELETE FROM menu_dishes WHERE menu_id = :menu_id");
    $stmt->execute(['menu_id' => $menu_id]);

    if (isset($_POST['selected_dishes'])) {
        foreach ($_POST['selected_dishes'] as $sanpham_id) {
            $stmt = $pdo->prepare("INSERT INTO menu_dishes (menu_id, sanpham_id) VALUES (:menu_id, :sanpham_id)");
            $stmt->execute(['menu_id' => $menu_id, 'sanpham_id' => $sanpham_id]);
        }
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$sql_sanpham = $pdo->query("SELECT * FROM tbl_sanpham ORDER BY sanpham_id");
$sql_dichvu = $pdo->query("SELECT dichvu_id, dichvu_name FROM tbl_dichvu ORDER BY dichvu_id");
$sql_menus = $pdo->query("SELECT tbl_menu.menu_id, tbl_menu.menu_name, tbl_menu.menu_mota, tbl_dichvu.dichvu_name FROM tbl_menu LEFT JOIN tbl_dichvu ON tbl_menu.dichvu_id = tbl_dichvu.dichvu_id WHERE tbl_menu.is_temporary = 0");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Quản lý thực đơn</title>
    <link href="../css/admin.css" rel="stylesheet" type="text/css" media="all" />
    <script>
    // JavaScript để tính tổng tiền các món đã chọn
    function updateTotal() {
        let total = 0;
        const checkboxes = document.querySelectorAll('input[name="selected_dishes[]"]:checked');
        checkboxes.forEach(checkbox => {
            const price = parseFloat(checkbox.dataset.price);
            total += price;
        });
        document.getElementById('total-price').innerText = total.toLocaleString('vi-VN') + " đ";
    }
    </script>
</head>

<body>
    <section class="admin-content">
        <?php
            include("headerAdmin.php");
        ?>
        <div class="admin-content-right">
            <div class="admin-content-right-category-add">
                <h1>Quản lý thực đơn</h1>
                <?php
                    // Kiểm tra nếu đang trong chế độ cập nhật
                    if (isset($_GET['quanly']) && $_GET['quanly'] == 'capnhat') {
                        $id_capnhat = $_GET['id'];
                        $stmt_capnhat = $pdo->prepare("SELECT * FROM tbl_menu WHERE menu_id = :menu_id");
                        $stmt_capnhat->execute(['menu_id' => $id_capnhat]);
                        $row_capnhat = $stmt_capnhat->fetch();
                    ?>
                <!-- Form cập nhật thực đơn -->
                <div class="trai">
                    <h2>Cập nhật thực đơn</h2>
                    <form action="" method="POST">
                        <input type="hidden" name="menu_id" value="<?php echo $row_capnhat['menu_id']; ?>">

                        <label for="menu_name">Tên thực đơn:</label>
                        <input type="text" id="menu_name" name="menu_name" class="form-control"
                            value="<?php echo htmlspecialchars($row_capnhat['menu_name']); ?>" required><br>

                        <label for="menu_mota">Mô tả:</label>
                        <textarea id="menu_mota" name="menu_mota"
                            class="form-control"><?php echo htmlspecialchars($row_capnhat['menu_mota']); ?></textarea><br>

                        <label for="dichvu_id">Chọn dịch vụ:</label>
                        <select id="dichvu_id" name="dichvu_id" class="form-control">
                            <?php
                                foreach ($sql_dichvu as $row) {
                                    $selected = $row['dichvu_id'] == $row_capnhat['dichvu_id'] ? 'selected' : '';
                                    echo '<option value="' . $row['dichvu_id'] . '" ' . $selected . '>' . htmlspecialchars($row['dichvu_name']) . '</option>';
                                }
                                ?>
                        </select><br>

                        <h3>Chọn món ăn:</h3>
                        <div class="dish-list-container">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Chọn</th>
                                    <th>Tên món ăn</th>
                                    <th>Giá</th>
                                </tr>
                                <?php
                                    $stmt_selected_dishes = $pdo->prepare("SELECT sanpham_id FROM menu_dishes WHERE menu_id = :menu_id");
                                    $stmt_selected_dishes->execute(['menu_id' => $id_capnhat]);
                                    $selected_dishes = $stmt_selected_dishes->fetchAll(PDO::FETCH_COLUMN);

                                    foreach ($sql_sanpham as $row) {
                                        $checked = in_array($row['sanpham_id'], $selected_dishes) ? 'checked' : '';
                                        echo '<tr>';
                                        echo '<td><input type="checkbox" name="selected_dishes[]" value="' . $row['sanpham_id'] . '" data-price="' . $row['sanpham_gia'] . '" onchange="updateTotal()" ' . $checked . '></td>';
                                        echo '<td>' . htmlspecialchars($row['sanpham_name']) . '</td>';
                                        echo '<td>' . number_format($row['sanpham_gia'], 0, ',', '.') . ' vnđ</td>';
                                        echo '</tr>';
                                    }
                                    ?>
                            </table>
                        </div>
                        <h4>Tổng tiền: <span id="total-price">0 đ</span></h4>
                        <input type="submit" class="btn" value="Cập nhật thực đơn">
                    </form>
                </div>
                <?php
                    } else {
                ?>
                <!-- Form thêm mới thực đơn -->
                <h2>Thêm thực đơn mới</h2>
                <form action="" method="POST">
                    <label for="menu_name">Tên thực đơn:</label>
                    <input type="text" id="menu_name" name="menu_name" class="form-control" required><br>

                    <label for="menu_mota">Mô tả:</label>
                    <textarea id="menu_mota" name="menu_mota" class="form-control"></textarea><br>

                    <label for="dichvu_id">Chọn dịch vụ:</label>
                    <select id="dichvu_id" name="dichvu_id" class="form-control">
                        <?php
                            foreach ($sql_dichvu as $row) {
                                echo '<option value="' . $row['dichvu_id'] . '">' . htmlspecialchars($row['dichvu_name']) . '</option>';
                            }
                            ?>
                    </select><br>

                    <h3>Chọn món ăn:</h3>
                    <div class="dish-list-container">
                        <table class="table table-bordered">
                            <tr>
                                <th>Chọn</th>
                                <th>Tên món ăn</th>
                                <th>Giá</th>
                            </tr>
                            <?php
                                foreach ($sql_sanpham as $row) {
                                    echo '<tr>';
                                    echo '<td><input type="checkbox" name="selected_dishes[]" value="' . $row['sanpham_id'] . '" data-price="' . $row['sanpham_gia'] . '" onchange="updateTotal()"></td>';
                                    echo '<td>' . htmlspecialchars($row['sanpham_name']) . '</td>';
                                    echo '<td>' . number_format($row['sanpham_gia'], 0, ',', '.') . ' vnđ</td>';
                                    echo '</tr>';
                                }
                                ?>
                        </table>
                    </div>
                    <h4>Tổng tiền: <span id="total-price">0 đ</span></h4>
                    <input type="submit" class="btn" value="Thêm thực đơn">
                </form>
                </div>
                <?php
                    }
                ?>
                <!-- Hiển thị danh sách thực đơn -->
                <div class="col-md-8">
                    <h2>Danh sách thực đơn</h2>
                    <table class="table table-bordered">
                        <tr>
                            <th>Thứ tự</th>
                            <th>Tên thực đơn</th>
                            <th>Mô tả</th>
                            <th>Dịch vụ</th>
                            <th>Tổng tiền</th>
                            <th>Món ăn</th>
                            <th>Quản lý</th>
                        </tr>
                        <?php
                        $i = 0;
                        foreach ($sql_menus as $menu) {
                            $i++;
                            $menu_id = $menu['menu_id'];

                            $stmt_total = $pdo->prepare("SELECT SUM(tbl_sanpham.sanpham_gia) AS total_price FROM menu_dishes JOIN tbl_sanpham ON menu_dishes.sanpham_id = tbl_sanpham.sanpham_id WHERE menu_dishes.menu_id = :menu_id");
                            $stmt_total->execute(['menu_id' => $menu_id]);
                            $total_price = $stmt_total->fetchColumn() ?? 0;

                            $stmt_menu_dishes = $pdo->prepare("SELECT tbl_sanpham.sanpham_name, tbl_sanpham.sanpham_gia FROM menu_dishes JOIN tbl_sanpham ON menu_dishes.sanpham_id = tbl_sanpham.sanpham_id WHERE menu_dishes.menu_id = :menu_id");
                            $stmt_menu_dishes->execute(['menu_id' => $menu_id]);
                            ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo htmlspecialchars($menu['menu_name']); ?></td>
                            <td><?php echo htmlspecialchars($menu['menu_mota']); ?></td>
                            <td><?php echo htmlspecialchars($menu['dichvu_name'] ?? 'Không có'); ?></td>
                            <td><?php echo number_format($total_price, 0, ',', '.') . ' vnđ'; ?></td>
                            <td>
                                <table class="table table-bordered">
                                    <tr>
                                        <th>Tên món ăn</th>
                                        <th>Giá</th>
                                    </tr>
                                    <?php
                                    foreach ($stmt_menu_dishes as $dish) {
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($dish['sanpham_name']) . '</td>';
                                        echo '<td>' . number_format($dish['sanpham_gia'], 0, ',', '.') . ' vnđ</td>';
                                        echo '</tr>';
                                    }
                                    ?>
                                </table>
                            </td>
                            <td>
                                <a href="?delete_menu_id=<?php echo $menu_id; ?>">Xóa</a>
                                || <a href="?quanly=capnhat&id=<?php echo $menu_id; ?>">Cập nhật</a>
                            </td>
                        </tr>
                        <?php
                        }
                        ?>
                    </table>
                </div>
            </div>
        </div>
    </section>
</body>

</html>
