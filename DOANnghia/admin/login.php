<?php
  session_start();
  include('../db/connect.php'); 
?>
<?php
  // session_destroy();
  // unset('dangnhap');
  if(isset($_POST['dangnhap'])) {
    $taikhoan = $_POST['taikhoan'];
    $matkhau = md5($_POST['matkhau']);
    if($taikhoan=='' || $matkhau ==''){
      echo '<p>Xin nhập đủ</p>';
    }else{
      $sql_select_admin = mysqli_query($con,"SELECT * FROM tbl_admin WHERE email='$taikhoan' AND password='$matkhau' LIMIT 1");
      $count = mysqli_num_rows($sql_select_admin);
      $row_dangnhap = mysqli_fetch_array($sql_select_admin);
      if($count>0){
        $_SESSION['dangnhap'] = $row_dangnhap['admin_name'];
        $_SESSION['admin_id'] = $row_dangnhap['admin_id'];
        header('Location: dashboard.php');
      }else{
        echo '<p>Tài khoản hoặc mật khẩu sai</p>';
      }
    }
  }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="../css/dangnhap.css" rel="stylesheet" type="text/css" media="all" />

    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>

    <title>Login form responsive</title>
</head>

<body>
    <div class="container">
        <div class="image-container">
            <img src="../images/2.png" alt="Login Image">
        </div>
        <div class="form-container">
            <h2>Đăng nhập</h2>
            <div class="form-group">
                <form action="" method="POST">
                    <label>Tài khoản</label><br>
                    <input type="text" name="taikhoan" placeholder="Điền Email" class="form-control"><br><br>
                    <label>Mật khẩu</label><br>
                    <input type="password" name="matkhau" placeholder="Điền mật khẩu" class="form-control"><br><br>
                    <input type="submit" name="dangnhap" class="btn btn-primary" value="Đăng nhập ">
                </form>
            </div>
        </div>
    </div>
</body>

</html>