<?php
    include('../db/connect.php');
?>
<?php
    if(isset($_POST['themdanhmuc'])){
        $tendanhmuc = $_POST['danhmuc'];
        $soluongkhach = $_POST['soluongkhach'];
        $sql_insert = "INSERT INTO halls(halls_name, capacity) VALUES (:halls_name, :capacity)";
        $stmt = $pdo->prepare($sql_insert);
        $stmt->execute(['halls_name' => $tendanhmuc, 'capacity' => $soluongkhach]);
    } elseif(isset($_POST['capnhatdanhmuc'])) {
        $id_post = $_POST['id_danhmuc'];
        $tendanhmuc = $_POST['danhmuc'];
        $soluongkhach = $_POST['soluongkhach'];
        $sql_update = "UPDATE halls SET halls_name = :halls_name, capacity = :capacity WHERE halls_id = :halls_id";
        $stmt = $pdo->prepare($sql_update);
        $stmt->execute(['halls_name' => $tendanhmuc, 'capacity' => $soluongkhach, 'halls_id' => $id_post]);
        header('Location: danhmuc.php');
    }
    if(isset($_GET['xoa'])){
        $id = $_GET['xoa'];
        $sql_xoa = "DELETE FROM halls WHERE halls_id = :halls_id";
        $stmt = $pdo->prepare($sql_xoa);
        $stmt->execute(['halls_id' => $id]);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome Admin</title>
    <link href="/css/admin.css" rel="stylesheet" type="text/css" media="all" />
</head>
<body>
    <section class="admin-content">
        <?php
            include("headerAdmin.php");
        ?>
        <div class="admin-content-right">
            <div class="admin-content-right-category-add">
                <?php
                if(isset($_GET['quanly']) == 'capnhat') {
                    $id_capnhat = $_GET['id'];
                    $sql_capnhat = "SELECT * FROM halls WHERE halls_id = :halls_id";
                    $stmt = $pdo->prepare($sql_capnhat);
                    $stmt->execute(['halls_id' => $id_capnhat]);
                    $row_capnhat = $stmt->fetch();
                ?>
                    <div class="col-md-4">
                        <h1>Cập nhật danh mục</h1>
                        <form action="" method="POST" >
                            <label>Tên danh mục</label>
                            <input type="text" class="form-control" name="danhmuc" value="<?php echo $row_capnhat['halls_name'] ?>"><br>
                            <label>Số lượng khách</label>
                            <input type="text" class="form-control" name="soluongkhach" value="<?php echo $row_capnhat['capacity'] ?>"><br>
                            <input type="hidden" name="id_danhmuc" value="<?php echo $row_capnhat['halls_id'] ?>">
                            <input type="submit" name="capnhatdanhmuc" value="Cập nhật danh mục" class="btn btn-default">
                        </form>
                    </div>
                <?php
                } else {
                ?>
                    <div class="col-md-4">
                        <h1>Thêm danh mục</h1>
                        <form action="" method="POST" >
                            <label>Tên danh mục</label>
                            <input type="text" class="form-control" name="danhmuc" placeholder="Tên danh mục"><br>
                            <label>Số lượng khách</label>
                            <input type="text" class="form-control" name="soluongkhach" placeholder="Số lượng khách"><br>
                            <input type="submit" name="themdanhmuc" value="Thêm danh mục" class="btn btn-default">
                        </form>
                    </div>
                <?php 
                }
                ?>
                <div class="col-md-8">
                <h4>Danh sách danh mục</h4>
                <?php
                $sql_select = "SELECT * FROM halls ORDER BY halls_id DESC";
                $stmt = $pdo->query($sql_select);
                ?>
                <table class="table table-bordered ">
                <tr>
                    <th>Thứ tự</th>
                    <th>Tên sảnh</th>
                    <th>Số lượng khách</th>
                    <th>Quản lý</th>
                </tr>
                <?php
                $i = 0;
                while($row_category = $stmt->fetch()) { 
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $row_category['halls_name'] ?></td>
                    <td><?php echo $row_category['capacity'] ?></td>
                    <td><a href="?xoa=<?php echo $row_category['halls_id'] ?>">Xóa</a> || <a href="?quanly=capnhat&id=<?php echo $row_category['halls_id'] ?>">Cập nhật</a></td>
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
