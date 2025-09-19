<?php
    include('../db/connect.php');
?>
<?php
    if(isset($_POST['themsanpham'])){
        $tensanpham = $_POST['tensanpham'];
        $hinhanh = $_FILES['hinhanh']['name'];
        $gia = $_POST['giasanpham'];
        $danhmuc = $_POST['danhmuc'];
        $path = '../images/';
        $hinhanh_tmp = $_FILES['hinhanh']['tmp_name'];
        $sql_insert_product = "INSERT INTO tbl_sanpham(sanpham_name, sanpham_gia, sanpham_image, danhmuc_id) VALUES (:sanpham_name, :sanpham_gia, :sanpham_image, :danhmuc_id)";
        $stmt = $pdo->prepare($sql_insert_product);
        $stmt->execute([
            'sanpham_name' => $tensanpham,
            'sanpham_gia' => $gia,
            'sanpham_image' => $hinhanh,
            'danhmuc_id' => $danhmuc
        ]);
        move_uploaded_file($hinhanh_tmp, $path.$hinhanh);
    } elseif(isset($_POST['capnhatsanpham'])) {
        $id_update = $_POST['id_update'];
        $tensanpham = $_POST['tensanpham'];
        $hinhanh = $_FILES['hinhanh']['name'];
        $hinhanh_tmp = $_FILES['hinhanh']['tmp_name'];
        $gia = $_POST['giasanpham'];
        $danhmuc = $_POST['danhmuc'];
        $path = '../images/';

        if($hinhanh == ''){
            $sql_update_image = "UPDATE tbl_sanpham SET sanpham_name = :sanpham_name, sanpham_gia = :sanpham_gia, danhmuc_id = :danhmuc_id WHERE sanpham_id = :sanpham_id";
            $stmt = $pdo->prepare($sql_update_image);
            $stmt->execute([
                'sanpham_name' => $tensanpham,
                'sanpham_gia' => $gia,
                'danhmuc_id' => $danhmuc,
                'sanpham_id' => $id_update
            ]);
        } else {
            move_uploaded_file($hinhanh_tmp, $path.$hinhanh);
            $sql_update_image = "UPDATE tbl_sanpham SET sanpham_name = :sanpham_name, sanpham_gia = :sanpham_gia, sanpham_image = :sanpham_image, danhmuc_id = :danhmuc_id WHERE sanpham_id = :sanpham_id";
            $stmt = $pdo->prepare($sql_update_image);
            $stmt->execute([
                'sanpham_name' => $tensanpham,
                'sanpham_gia' => $gia,
                'sanpham_image' => $hinhanh,
                'danhmuc_id' => $danhmuc,
                'sanpham_id' => $id_update
            ]);
        }
        header('Location: sanpham.php');
    }
?>
<?php
    if(isset($_GET['xoa'])){
        $id = $_GET['xoa'];
        $sql_xoa = "DELETE FROM tbl_sanpham WHERE sanpham_id = :sanpham_id";
        $stmt = $pdo->prepare($sql_xoa);
        $stmt->execute(['sanpham_id' => $id]);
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
            <div class="admin-content-right-category-add">
                <?php
                $sql_danhmuc = "SELECT * FROM tbl_danhmuc ORDER BY danhmuc_id DESC";
                if(isset($_GET['quanly']) == 'capnhat'){
                    $id_capnhat = $_GET['capnhat_id'];
                    $sql_capnhat = "SELECT * FROM tbl_sanpham WHERE sanpham_id = :sanpham_id";
                    $stmt = $pdo->prepare($sql_capnhat);
                    $stmt->execute(['sanpham_id' => $id_capnhat]);
                    $row_capnhat = $stmt->fetch();
                    $id_category_1 = $row_capnhat['danhmuc_id'];
                ?>
                    <div class="col-md-4">
                        <h1>Cập nhật món ăn</h1>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <label>Tên món ăn</label>
                            <input type="text" class="form-control" name="tensanpham" value="<?php echo $row_capnhat['sanpham_name'] ?>"><br>
                            <input type="hidden" class="form-control" name="id_update" value="<?php echo $row_capnhat['sanpham_id'] ?>">
                            <label>Hình ảnh</label>
                            <input type="file" class="form-control" name="hinhanh"><br>
                            <img src="../images/<?php echo $row_capnhat['sanpham_image'] ?>" height="80" width="80"><br>
                            <label>Giá</label>
                            <input type="text" class="form-control" name="giasanpham" value="<?php echo $row_capnhat['sanpham_gia'] ?>"><br>
                            <label>Danh mục</label>
                            <?php
                            $stmt_danhmuc = $pdo->query($sql_danhmuc);
                            ?>
                            <select name="danhmuc" class="form-control">
                                <option value="0">-----Chọn danh mục-----</option>
                                <?php
                                while($row_danhmuc = $stmt_danhmuc->fetch()){
                                    if($id_category_1 == $row_danhmuc['danhmuc_id']){
                                ?>
                                <option selected value="<?php echo $row_danhmuc['danhmuc_id'] ?>"><?php echo $row_danhmuc['danhmuc_name'] ?></option>
                                <?php 
                                    }else{
                                ?>
                                <option value="<?php echo $row_danhmuc['danhmuc_id'] ?>"><?php echo $row_danhmuc['danhmuc_name'] ?></option>
                                <?php
                                    }
                                }
                                ?>
                            </select><br>
                            <input type="submit" name="capnhatsanpham" value="Cập nhật sản phẩm" class="btn btn-default">
                        </form>
                    </div>
                <?php
                } else {
                ?>
                    <div class="col-md-4">
                        <h1>Thêm món ăn</h1>
                        <form action="" method="POST" enctype="multipart/form-data">
                        <label>Tên món ăn</label>
                            <input type="text" class="form-control" name="tensanpham" placeholder="Tên món ăn"><br>
                            <label>Hình ảnh</label>
                            <input type="file" class="form-control" name="hinhanh" ><br>
                            <label>Giá</label>
                            <input type="text" class="form-control" name="giasanpham" placeholder="Giá món ăn"><br>
                            <label>Danh mục</label>
                            <?php
                            $stmt_danhmuc = $pdo->query($sql_danhmuc);
                            ?>
                            <select name="danhmuc" class="form-control">
                                <option value="0">-----Chọn danh mục-----</option>
                                <?php
                                while($row_danhmuc = $stmt_danhmuc->fetch()){
                                ?>
                                <option value="<?php echo $row_danhmuc['danhmuc_id'] ?>"><?php echo $row_danhmuc['danhmuc_name'] ?></option>
                                <?php 
                                }
                                ?>
                            </select><br>
                            <input type="submit" name="themsanpham" value="Thêm món ăn" class="btn btn-default">
                        </form>
                    </div>
                <?php 
                }
                ?>
                <div class="col-md-8">
                <h4>Danh sách món ăn</h4>
                <?php
                    $sql_select_sp = "SELECT * FROM tbl_sanpham INNER JOIN tbl_danhmuc ON tbl_sanpham.danhmuc_id = tbl_danhmuc.danhmuc_id ORDER BY tbl_sanpham.sanpham_id DESC";
                    $stmt_sp = $pdo->query($sql_select_sp);
                ?>
                <table class="table table-bordered ">
                    <tr>
                        <th>Thứ tự</th>
                        <th>Tên món ăn</th>
                        <th>Giá</th>
                        <th>Hình ảnh</th>
                        <th>Danh mục</th>
                        <th>Quản lý</th>
                    </tr>
                    <?php
                    $i = 0;
                    while($row_sp = $stmt_sp->fetch()){ 
                        $i++;
                    ?>
                    <tr>
                        <td><?php echo $i ?></td>
                        <td><?php echo $row_sp['sanpham_name'] ?></td>
                        <td><?php echo number_format($row_sp['sanpham_gia']).'vnđ' ?></td>
                        <td><img src="../images/<?php echo $row_sp['sanpham_image'] ?>" height="100" width="80"></td>
                        <td><?php echo $row_sp['danhmuc_name'] ?></td>
                        <td><a href="?xoa=<?php echo $row_sp['sanpham_id'] ?>">Xóa</a> || <a href="sanpham.php?quanly=capnhat&capnhat_id=<?php echo $row_sp['sanpham_id'] ?>">Cập nhật</a></td>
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
