<?php
session_start();
include("config/database.php");

$error = "";
$success = "";

if(isset($_POST['register'])){

$hoten = $conn->real_escape_string($_POST['hoten']);
$email = $conn->real_escape_string($_POST['email']);
$matkhau = $conn->real_escape_string($_POST['matkhau']);
$sdt = $conn->real_escape_string($_POST['sdt']);
$diachi = $conn->real_escape_string($_POST['diachi']);

if($hoten == "" || $email == "" || $matkhau == ""){
    $error = "Vui lòng nhập đầy đủ thông tin";
}else{

$check = $conn->query("SELECT * FROM nguoidung WHERE email='$email'");

if($check && $check->num_rows > 0){

$error="Email đã tồn tại!";

}else{

$sql="INSERT INTO nguoidung(hoten,email,matkhau,sdt,diachi,role,ngaytao)
VALUES('$hoten','$email','$matkhau','$sdt','$diachi','user',NOW())";

if($conn->query($sql)){

$success="Đăng ký thành công!";

}else{

$error="Lỗi SQL: ".$conn->error;

}

}

}

}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Botanica - Đăng ký</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
margin:0;
height:100vh;
font-family:'Segoe UI',sans-serif;
display:flex;
align-items:center;
justify-content:center;
background:url('assets/images/8.png') center/cover no-repeat;
}

.auth-wrapper{
width:100%;
max-width:450px;
background:rgba(255,255,255,0.9);
padding:40px;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

.welcome-title{
font-size:28px;
font-weight:700;
margin-bottom:10px;
}

.sub-text{
color:#666;
margin-bottom:25px;
}

.form-control{
border-radius:10px;
padding:12px;
margin-bottom:15px;
}

.btn-register{
width:100%;
padding:12px;
border-radius:10px;
background:#4CAF50;
border:none;
color:white;
font-weight:600;
}

.btn-register:hover{
background:#43a047;
}

.login-text{
text-align:center;
margin-top:20px;
}

.login-text a{
color:#4CAF50;
text-decoration:none;
font-weight:600;
}

.error{
color:red;
margin-top:10px;
}

.success{
color:green;
margin-top:10px;
}

</style>
</head>

<body>

<div class="auth-wrapper">

<h2 class="welcome-title">🌿 Tạo tài khoản Botanica</h2>

<p class="sub-text">Tham gia cùng chúng tôi để mua sắm dễ dàng hơn</p>

<form method="POST" action="">

<input type="text" class="form-control" name="hoten" placeholder="Họ và tên" required>

<input type="email" class="form-control" name="email" placeholder="Email" required>

<input type="password" class="form-control" name="matkhau" placeholder="Mật khẩu" required>

<input type="text" class="form-control" name="sdt" placeholder="Số điện thoại">

<input type="text" class="form-control" name="diachi" placeholder="Địa chỉ">

<button type="submit" name="register" class="btn btn-register">
Đăng ký
</button>

<?php
if($error!=""){
echo "<p class='error'>$error</p>";
}

if($success!=""){
echo "<p class='success'>$success</p>";
}
?>

</form>

<div class="login-text">
Đã có tài khoản? <a href="login.php">Đăng nhập</a>
</div>

</div>

</body>
</html>