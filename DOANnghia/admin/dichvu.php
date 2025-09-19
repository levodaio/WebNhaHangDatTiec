<?php
    include('../db/connect.php');
?>
<?php
    if(isset($_POST['themdichvu'])){
        $tendichvu = $_POST['dichvu'];
        $mota = $_POST['mota'];
        $sql_insert = "INSERT INTO tbl_dichvu(dichvu_name, dichvu_mota) VALUES (:dichvu_name, :dichvu_mota)";
        $stmt = $pdo->prepare($sql_insert);
        $stmt->execute(['dichvu_name' => $tendichvu, 'dichvu_mota' => $mota]);
    } elseif(isset($_POST['capnhatdichvu'])) {
        $id_post = $_POST['id_dichvu'];
        $tendichvu = $_POST['dichvu'];
        $mota = $_POST['mota'];
        $sql_update = "UPDATE tbl_dichvu SET dichvu_name = :dichvu_name, dichvu_mota = :dichvu_mota WHERE dichvu_id = :dichvu_id";
        $stmt = $pdo->prepare($sql_update);
        $stmt->execute(['dichvu_name' => $tendichvu, 'dichvu_mota' => $mota, 'dichvu_id' => $id_post]);
        header('Location: dichvu.php');
    }
    if(isset($_GET['xoa'])){
        $id = $_GET['xoa'];
        $sql_xoa = "DELETE FROM tbl_dichvu WHERE dichvu_id = :dichvu_id";
        $stmt = $pdo->prepare($sql_xoa);
        $stmt->execute(['dichvu_id' => $id]);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quản lý dịch vụ</title>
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
                    $sql_capnhat = "SELECT * FROM tbl_dichvu WHERE dichvu_id = :dichvu_id";
                    $stmt = $pdo->prepare($sql_capnhat);
                    $stmt->execute(['dichvu_id' => $id_capnhat]);
                    $row_capnhat = $stmt->fetch();
                ?>
                    <div class="col-md-4">
                        <h1>Cập nhật dịch vụ</h1>
                        <form action="" method="POST" >
                            <label>Tên dịch vụ</label>
                            <input type="text" class="form-control" name="dichvu" value="<?php echo $row_capnhat['dichvu_name'] ?>"><br>
                            <label>Mô tả</label>
                            <input type="text" class="form-control" name="mota" value="<?php echo $row_capnhat['dichvu_mota'] ?>"><br>
                            <input type="hidden" name="id_dichvu" value="<?php echo $row_capnhat['dichvu_id'] ?>">
                            <input type="submit" name="capnhatdichvu" value="Cập nhật dịch vụ" class="btn btn-default">
                        </form>
                    </div>
                <?php
                } else {
                ?>
                    <div class="col-md-4">
                        <h1>Thêm dịch vụ</h1>
                        <form action="" method="POST" >
                            <label>Tên dịch vụ</label>
                            <input type="text" class="form-control" name="dichvu" placeholder="Tên dịch vụ"><br>
                            <label>Mô tả</label>
                            <input type="text" class="form-control" name="mota" placeholder="Mô tả"><br>
                            <input type="submit" name="themdichvu" value="Thêm dịch vụ" class="btn btn-default">
                        </form>
                    </div>
                <?php 
                }
                ?>
                <div class="col-md-8">
                <h4>Danh sách dịch vụ</h4>
                <?php
                $sql_select = "SELECT * FROM tbl_dichvu ORDER BY dichvu_id DESC";
                $stmt = $pdo->query($sql_select);
                ?>
                <table class="table table-bordered ">
                <tr>
                    <th>Thứ tự</th>
                    <th>Tên dịch vụ</th>
                    <th>Mô tả</th>
                    <th>Quản lý</th>
                </tr>
                <?php
                $i = 0;
                while($row_dichvu = $stmt->fetch()) { 
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $row_dichvu['dichvu_name'] ?></td>
                    <td><?php echo $row_dichvu['dichvu_mota'] ?></td>
                    <td><a href="?xoa=<?php echo $row_dichvu['dichvu_id'] ?>">Xóa</a> || <a href="?quanly=capnhat&id=<?php echo $row_dichvu['dichvu_id'] ?>">Cập nhật</a></td>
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
