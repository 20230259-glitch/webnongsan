<?php
session_start();
include("config/database.php"); // file kết nối CSDL

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $matkhau = $_POST['matkhau'];

    $query = mysqli_query($conn, 
        "SELECT * FROM nguoidung WHERE email='$email' LIMIT 1"
    );

   if(mysqli_num_rows($query) > 0){

    $user = mysqli_fetch_assoc($query);

    if($matkhau === $user['matkhau']){

        $_SESSION['user_id'] = $user['makh'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['hoten'];
        $_SESSION['role'] = $user['role'];

        header("Location: index.php");
        exit();

    } else {
        $error = "Sai mật khẩu!";
    }

} else {
    $error = "Email chưa được đăng ký!";
}
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Green Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    height:100vh;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#0f3d2e,#1b5e20,#2e7d32);
    display:flex;
    align-items:center;
    justify-content:center;
}

.login-card{
    width:900px;
    max-width:95%;
    background:#062d21;
    border-radius:25px;
    display:flex;
    padding:50px;
    box-shadow:0 30px 80px rgba(242,255,0,0.4);
    transform:scale(1.1);
}

.login-left{
    width:55%;
    color:white;
}

.login-left h2{
    color:#a5ff00;
    margin-bottom:10px;
}

.login-left p{
    color:#bbb;
    margin-bottom:30px;
}

.input-box{
    margin-bottom:20px;
}

.input-box label{
    font-size:14px;
    color:#ddd;
}

.input-box input{
    width:100%;
    padding:12px 15px;
    margin-top:6px;
    border-radius:30px;
    border:2px solid #2e7d32;
    background:transparent;
    color:white;
    outline:none;
    transition:0.3s;
}

.input-box input:focus{
    border-color:#a5ff00;
    box-shadow:0 0 10px #66bb6a;
}

.options{
    display:flex;
    justify-content:space-between;
    font-size:13px;
    margin-bottom:20px;
    color:#ccc;
}

.options a{
    color:#a5ff00;
    text-decoration:none;
}

.btn-login{
    width:100%;
    padding:12px;
    border-radius:30px;
    border:none;
    font-weight:600;
    background:linear-gradient(135deg,#66bb6a,#2e7d32);
    color:white;
    cursor:pointer;
    transition:0.3s;
}

.btn-login:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

.error{
    color:#ff5252;
    margin-top:10px;
}

.switch-auth{
    margin-top:20px;
    text-align:center;
    font-size:14px;
    color:#ccc;
}

.switch-auth a{
    color:#a5ff00;
    text-decoration:none;
    font-weight:600;
}

.login-right{
    width:45%;
    display:flex;
    align-items:center;
    justify-content:center;
}

.circle-avatar{
    width:260px;
    height:260px;
    border-radius:50%;
    background:radial-gradient(circle,#a5ff00,#2e7d32);
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
}

.circle-avatar img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
}
@media(max-width:768px){

body{
    padding:20px;
}

.login-card{
    flex-direction:column;
    padding:25px;
    border-radius:20px;
    transform:scale(1);
}

.login-left{
    width:100%;
    text-align:left;
}

.login-left h2{
    font-size:22px;
}

.login-left p{
    font-size:14px;
    margin-bottom:20px;
}

.input-box input{
    padding:10px 12px;
    font-size:14px;
}

.options{
    font-size:12px;
}

.btn-login{
    padding:10px;
    font-size:15px;
}

.switch-auth{
    font-size:13px;
}

.login-right{
    width:100%;
    margin-top:25px;
}

.circle-avatar{
    width:160px;
    height:160px;
    margin:auto;
}

}
</style>
</head>

<body>

<div class="login-card">

<div class="login-left">
    <h2>WELCOME BACK!</h2>
    <p>Chào mừng trở lại Botanica 🌿</p>

    <form method="POST">

        <div class="input-box">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="input-box">
            <label>Mật khẩu</label>
            <input type="password" name="matkhau" required>
        </div>

        <div class="options">
            <span><input type="checkbox"> Ghi nhớ</span>
            <a href="#">Quên mật khẩu?</a>
        </div>

        <button type="submit" name="login" class="btn-login">
            Đăng nhập
        </button>

        <?php if(isset($error)){ ?>
            <div class="error"><?php echo $error; ?></div>
        <?php } ?>

    </form>

    <div class="switch-auth">
        Chưa có tài khoản?
        <a href="register.php">Đăng ký</a>
    </div>
</div>

<div class="login-right">
    <div class="circle-avatar">
        <img src="assets/images/9.png">
    </div>
</div>

</div>

</body>
</html>