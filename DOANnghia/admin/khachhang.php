<?php
include('../db/connect.php');

if (isset($_POST['themkhachhang'])) {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $fullname = $_POST['fullname'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $gender = $_POST['gender'] ?? '';

    $sql_insert = $pdo->prepare("INSERT INTO users (username, email, password, fullname, phone, dob, gender) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $sql_insert->execute([$username, $email, $password, $fullname, $phone, $dob, $gender]);
} elseif (isset($_POST['capnhatkhachhang'])) {
    $id_post = $_POST['id_khachhang'] ?? '';
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $fullname = $_POST['fullname'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $gender = $_POST['gender'] ?? '';

    $sql_update = $pdo->prepare("UPDATE users SET username = ?, email = ?, password = ?, fullname = ?, phone = ?, dob = ?, gender = ? WHERE id = ?");
    $sql_update->execute([$username, $email, $password, $fullname, $phone, $dob, $gender, $id_post]);
    header('Location:khachhang.php');
}

if (isset($_GET['xoa'])) {
    $id = $_GET['xoa'] ?? '';
    $sql_xoa = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $sql_xoa->execute([$id]);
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
                if (isset($_GET['quanly']) && $_GET['quanly'] == 'capnhat') {
                    $id_capnhat = $_GET['id'] ?? '';
                    $sql_capnhat = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                    $sql_capnhat->execute([$id_capnhat]);
                    $row_capnhat = $sql_capnhat->fetch();
                ?>
                    <div class="col-md-4">
                        <h1>Cập nhật khách hàng</h1>
                        <form action="" method="POST">
                            <label>Username</label>
                            <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($row_capnhat['username'] ?? ''); ?>"><br>
                            <label>Email</label>
                            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($row_capnhat['email'] ?? ''); ?>"><br>
                            <label>Password</label>
                            <input type="password" class="form-control" name="password" value="<?php echo htmlspecialchars($row_capnhat['password'] ?? ''); ?>"><br>
                            <label>Full Name</label>
                            <input type="text" class="form-control" name="fullname" value="<?php echo htmlspecialchars($row_capnhat['fullname'] ?? ''); ?>"><br>
                            <label>Phone</label>
                            <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($row_capnhat['phone'] ?? ''); ?>"><br>
                            <label>Date of Birth</label>
                            <input type="date" class="form-control" name="dob" value="<?php echo htmlspecialchars($row_capnhat['dob'] ?? ''); ?>"><br>
                            <label>Gender</label>
                            <input type="text" class="form-control" name="gender" value="<?php echo htmlspecialchars($row_capnhat['gender'] ?? ''); ?>"><br>
                            <input type="hidden" class="form-control" name="id_khachhang" value="<?php echo htmlspecialchars($row_capnhat['id'] ?? ''); ?>">
                            <input type="submit" name="capnhatkhachhang" value="Cập nhật khách hàng" class="btn btn-default">
                        </form>
                    </div>
                <?php
                } else {
                ?>
                    <div class="col-md-4">
                        <h1>Thêm khách hàng</h1>
                        <form action="" method="POST">
                            <label>Username</label>
                            <input type="text" class="form-control" name="username" placeholder="Username"><br>
                            <label>Email</label>
                            <input type="email" class="form-control" name="email" placeholder="Email"><br>
                            <label>Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Password"><br>
                            <label>Full Name</label>
                            <input type="text" class="form-control" name="fullname" placeholder="Full Name"><br>
                            <label>Phone</label>
                            <input type="text" class="form-control" name="phone" placeholder="Phone"><br>
                            <label>Date of Birth</label>
                            <input type="date" class="form-control" name="dob" placeholder="Date of Birth"><br>
                            <label>Gender</label>
                            <input type="text" class="form-control" name="gender" placeholder="Gender"><br>
                            <input type="submit" name="themkhachhang" value="Thêm khách hàng" class="btn btn-default">
                        </form>
                    </div>
                <?php 
                }
                ?>
                <div class="col-md-8">
                    <h4>Danh sách khách hàng</h4>
                    <?php
                    $sql_select = $pdo->prepare("SELECT * FROM users ORDER BY id DESC");
                    $sql_select->execute();
                    $result = $sql_select->fetchAll();
                    ?>
                    <table class="table table-bordered">
                        <tr>
                            <th>Thứ tự</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Full Name</th>
                            <th>Phone</th>
                            <th>Date of Birth</th>
                            <th>Gender</th>
                            <th>Quản lý</th>
                        </tr>
                        <?php
                        $i = 0;
                        foreach ($result as $row_khachhang) {
                            $i++;
                        ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo htmlspecialchars($row_khachhang['username'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row_khachhang['email'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row_khachhang['fullname'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row_khachhang['phone'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row_khachhang['dob'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row_khachhang['gender'] ?? ''); ?></td>
                                <td><a href="?xoa=<?php echo $row_khachhang['id']; ?>">Xóa</a> || <a href="?quanly=capnhat&id=<?php echo $row_khachhang['id']; ?>">Cập nhật</a></td>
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
