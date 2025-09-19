<?php
include('../db/connect.php');

// Handle form submission to add a new menu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $menu_name = $_POST['menu_name'];
    $menu_mota = $_POST['menu_mota'];

    // Insert the menu into the tbl_menu
    mysqli_query($con, "INSERT INTO tbl_menu (menu_name, menu_mota) VALUES ('$menu_name', '$menu_mota')");
    $menu_id = mysqli_insert_id($con); // Get the last inserted menu ID

    // Loop through the quantities and insert into menu_dishes
    foreach ($_POST['quantities'] as $sanpham_id => $soluong) {
        if ($soluong > 0) {
            mysqli_query($con, "INSERT INTO menu_dishes (menu_id, sanpham_id, soluong) VALUES ('$menu_id', '$sanpham_id', '$soluong')");
        }
    }

    
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Thêm thực đơn</title>
</head>

<body>
    <?php
            include("headerAdmin.php");
        ?>
    <h1>Thêm thực đơn mới</h1>
    <form action="" method="POST">
        <label>Tên thực đơn:</label>
        <input type="text" name="menu_name" required><br>

        <label>Mô tả:</label>
        <textarea name="menu_mota"></textarea><br>

        <h3>Chọn món ăn:</h3>
        <table>
            <tr>
                <th>Tên món ăn</th>
                <th>Giá</th>
                <th>Số lượng</th>
            </tr>
            <?php
            $sql_sanpham = mysqli_query($con, "SELECT * FROM tbl_sanpham");
            while ($row = mysqli_fetch_array($sql_sanpham)) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($row['sanpham_name']) . '</td>';
                echo '<td>' . number_format($row['sanpham_gia'], 0, ',', '.') . ' vnđ</td>';
                echo '<td><input type="number" name="quantities[' . $row['sanpham_id'] . ']" value="0" min="0"></td>';
                echo '</tr>';
            }
            ?>
        </table>
        <input type="submit" value="Thêm thực đơn">
    </form>
</body>

</html>