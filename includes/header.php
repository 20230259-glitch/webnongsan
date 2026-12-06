<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
$current_path = $_SERVER['PHP_SELF'];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Botanica - Organic Store</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* ===== GLOBAL FIX ===== */

*{
box-sizing:border-box;
max-width:100%;
}

/* ===== NAVBAR ===== */

.navbar{
background:linear-gradient(135deg,#2e7d32,#66bb6a);
position:fixed;
top:0;
left:0;
width:100%;
z-index:9999;
transition:0.3s;
padding:14px 0;
}
body{
margin:0;
overflow-x:hidden;
padding-top:65px;
}

.navbar.scrolled{
backdrop-filter:blur(10px);
box-shadow:0 10px 25px rgba(0,0,0,0.2);
padding:8px 0;
}

.navbar-brand{
font-weight:700;
letter-spacing:1px;
font-size:24px;
}

.nav-link{
color:white !important;
font-weight:500;
position:relative;
margin:0 8px;
transition:all 0.3s ease;
}

/* hover chữ */

.nav-link:hover{
color:#d1fae5 !important;
}

/* hiệu ứng gạch chân */

.nav-link::after{
content:"";
position:absolute;
left:0;
bottom:-5px;
width:0%;
height:2px;
background:#ffd54f;
transition:0.3s;
}

.nav-link:hover::after{
width:100%;
}

/* menu active */

.nav-link.active::after{
width:100%;
background:#ffd54f;
}

/* ===== CART BUTTON ===== */

.cart-btn{
background:white;
border-radius:50px;
padding:8px 15px;
transition:0.3s;
position:relative;
}

.cart-btn:hover{
transform:translateY(-3px);
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

/* ===== LOGOUT BUTTON ===== */

.logout-btn-text{
padding:8px 20px;
border-radius:40px;
background:linear-gradient(135deg,#ffffff,#e8f5e9);
color:#2e7d32;
text-decoration:none;
font-weight:600;
transition:0.3s;
box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

.logout-btn-text:hover{
transform:translateY(-3px);
box-shadow:0 15px 35px rgba(0,0,0,0.25);
background:linear-gradient(135deg,#ffffff,#c8e6c9);
}

/* ===== MOBILE ===== */

@media (max-width:768px){

.navbar-brand{
font-size:20px;
}

}
/* MENU ACTIVE */

.nav-link.active{
color:#ffd54f !important;
font-weight:700;
}
#cart-count:empty{
display:none;
}

/* ===== USER ACCOUNT BOX ===== */

.user-box{
display:flex;
align-items:center;
gap:10px;
margin-right:15px;
color:white;
text-decoration:none;
transition:0.3s;
}

.user-box:hover{
transform:translateY(-2px);
}

.user-avatar{
width:38px;
height:38px;
border-radius:50%;
background:white;
color:#2e7d32;
display:flex;
align-items:center;
justify-content:center;
font-weight:700;
font-size:16px;
}

.user-info{
line-height:1.1;
}

.user-name{
font-size:14px;
font-weight:600;
color:white;
}

.user-email{
font-size:11px;
opacity:0.9;
color:#e8f5e9;
}
html,body{
width:100%;
overflow-x:hidden;
}
.user-email{
font-size:11px;
opacity:0.9;
color:#e8f5e9;
max-width:120px;
white-space:nowrap;
overflow:hidden;
text-overflow:ellipsis;
}
@media (max-width:768px){

.navbar-nav{
margin-top:15px;
}

.user-box{
margin:10px 0;
}

.cart-btn{
margin-right:10px;
}

}
</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container-fluid px-3">

<!-- LOGO -->
<a class="navbar-brand" href="../index.php">
<i class="fa-solid fa-leaf me-2"></i> Botanica
</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<!-- MENU LEFT -->

<ul class="navbar-nav me-auto">

<li class="nav-item">
<a class="nav-link <?php if(strpos($current_path,'admin') !== false || $current_page=='quanly.php') echo 'active'; ?>" href="quanly.php">
Quản Lý
</a>
</li>

<li class="nav-item">
<a class="nav-link <?php if($current_page=='thongtinshop.php') echo 'active'; ?>" href="../thongtinshop.php">
Shop
</a>
</li>

<li class="nav-item">
<a class="nav-link <?php if($current_page=='blog.php') echo 'active'; ?>" href="../blog.php">
Blog
</a>
</li>

<li class="nav-item">
<a class="nav-link <?php if($current_page=='pages.php') echo 'active'; ?>" href="../pages.php">
Pages
</a>
</li>

</ul>

<!-- RIGHT SIDE -->

<div class="d-flex align-items-center ms-auto">

<?php if(isset($_SESSION['user_email'])){ ?>

<a href="taikhoan.php" class="user-box text-decoration-none">

<div class="user-avatar">
<?php echo strtoupper(substr($_SESSION['user_name'],0,1)); ?>
</div>

<div class="user-info">
<div class="user-name"><?php echo $_SESSION['user_name']; ?></div>
<div class="user-email"><?php echo $_SESSION['user_email']; ?></div>
</div>

</a>

<?php } ?>

<!-- CART -->
<a href="giohang.php" class="cart-btn me-3">
<i class="fa fa-shopping-cart text-success"></i>

<?php
$cart_count = 0;

if(isset($_SESSION['cart'])){
    $cart_count = count($_SESSION['cart']); 
}
?>

<span id="cart-count"
class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-danger">
<?php echo $cart_count; ?>
</span>

</a>
<!-- ACCOUNT -->

<?php if(isset($_SESSION['user_id'])){ ?>

<a href="logout.php" class="logout-btn-text">
<i class="bi bi-box-arrow-right me-2"></i> Đăng xuất
</a>

<?php } else { ?>

<a class="nav-link me-3" href="login.php">Đăng nhập</a>
<a class="nav-link" href="register.php">Đăng ký</a>

<?php } ?>

</div>

</div>
</div>
</nav>

<script>

window.addEventListener("scroll", function(){

let navbar = document.querySelector(".navbar");

if(window.scrollY > 50){
navbar.classList.add("scrolled");
}else{
navbar.classList.remove("scrolled");
}

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>