<?php
	session_start();
	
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
                <h1>Thông tin nhà hàng</h1>
                <form action="" method="POST" enctype="multipart/form-data">
					<label>Tên nhà hàng*</label>
					<input type="text" class="form-control" name="tenbaiviet" value=""><br>
					<input type="hidden" class="form-control" name="id_update" value="">
                    <label>Liên hệ*</label>
					<input type="text" class="form-control" name="tenbaiviet" value=""><br>
                    <input type="hidden" class="form-control" name="lh_update" value="">
					<label>Địa chỉ*</label>
					<input type="text" class="form-control" name="tenbaiviet" value=""><br>
                    <input type="hidden" class="form-control" name="dc_update" value=""><br>
					<label>Banner món ăn*</label><br><br>
					<img src="../images/banner5.png" height="300px" width="500px"><br>
					<input type="file" class="form-control" name="hinhanh"><br>
                    <button type="submit" name="capnhatbaiviet" value="Cập nhật thông tin">Cập nhật thông tin</button>
				</form>
            </div>
        </div>
    </section>
</body>
</html>