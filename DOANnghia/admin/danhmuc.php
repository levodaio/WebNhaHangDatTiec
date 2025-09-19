<?php
    include('../db/connect.php');
?>
<?php
    if(isset($_POST['themdanhmuc'])){
        $tendanhmuc = $_POST['danhmuc'];
        $sql_insert = "INSERT INTO tbl_danhmuc(danhmuc_name) VALUES (:danhmuc_name)";
        $stmt = $pdo->prepare($sql_insert);
        $stmt->execute(['danhmuc_name' => $tendanhmuc]);
    } elseif(isset($_POST['capnhatdanhmuc'])) {
        $id_post = $_POST['id_danhmuc'];
        $tendanhmuc = $_POST['danhmuc'];
        $sql_update = "UPDATE tbl_danhmuc SET danhmuc_name = :danhmuc_name WHERE danhmuc_id = :danhmuc_id";
        $stmt = $pdo->prepare($sql_update);
        $stmt->execute(['danhmuc_name' => $tendanhmuc, 'danhmuc_id' => $id_post]);
        header('Location: danhmuc.php');
    }
    if(isset($_GET['xoa'])){
        $id = $_GET['xoa'];
        $sql_xoa = "DELETE FROM tbl_danhmuc WHERE danhmuc_id = :danhmuc_id";
        $stmt = $pdo->prepare($sql_xoa);
        $stmt->execute(['danhmuc_id' => $id]);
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
                    $sql_capnhat = "SELECT * FROM tbl_danhmuc WHERE danhmuc_id = :danhmuc_id";
                    $stmt = $pdo->prepare($sql_capnhat);
                    $stmt->execute(['danhmuc_id' => $id_capnhat]);
                    $row_capnhat = $stmt->fetch();
                ?>
                    <div class="col-md-4">
                        <h1>Cập nhật danh mục</h1>
                        <label>Tên danh mục</label>
                        <form action="" method="POST" >
                        <input type="text" class="form-control" name="danhmuc" value="<?php echo $row_capnhat['danhmuc_name'] ?>"><br>
                        <input type="hidden" class="form-control" name="id_danhmuc" value="<?php echo $row_capnhat['danhmuc_id'] ?>">
                        <input type="submit" name="capnhatdanhmuc" value="Cập nhật danh mục" class="btn btn-default">
                        </form>
                    </div>
                <?php
                } else {
                ?>
                    <div class="col-md-4">
                        <h1>Thêm danh mục</h1>
                        <label>Tên danh mục</label>
                        <form action="" method="POST" >
                        <input type="text" class="form-control" name="danhmuc" placeholder="Tên danh mục"><br>
                        <input type="submit" name="themdanhmuc" value="Thêm danh mục" class="btn btn-default">
                        </form>
                    </div>
                <?php 
                }
                ?>
                <div class="col-md-8">
                <h4>Danh sách danh mục</h4>
                <?php
                $sql_select = "SELECT * FROM tbl_danhmuc ORDER BY danhmuc_id DESC";
                $stmt = $pdo->query($sql_select);
                ?>
                <table class="table table-bordered ">
                <tr>
                    <th>Thứ tự</th>
                    <th>Tên danh mục</th>
                    <th>Quản lý</th>
                </tr>
                <?php
                $i = 0;
                while($row_category = $stmt->fetch()) { 
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $row_category['danhmuc_name'] ?></td>
                    <td><a href="?xoa=<?php echo $row_category['danhmuc_id'] ?>">Xóa</a> || <a href="?quanly=capnhat&id=<?php echo $row_category['danhmuc_id'] ?>">Cập nhật</a></td>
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
