<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php 
session_start();
include("config/database.php"); 

if(isset($_POST['save_voucher'])){
    $_SESSION['voucher'] = $_POST['voucher'];
    header("Location: index.php#voucher-section");
    exit();
}
include("includes/header.php"); 

?>
<script>
function toggleStory(card){
    card.classList.toggle("active");
}
</script>
<style>
body{
    font-family:'Segoe UI',sans-serif;
    background:#f4fff4;
}

/* ===== HERO PREMIUM LUXURY ===== */

.hero{
    position:relative;
    width:100%;
    min-height:450px;
    display:flex;
    align-items:center;
    background: url('assets/images/anh_chinh.jpg') center/cover no-repeat;
    color:white;
    overflow:hidden;
}

/* hiệu ứng zoom nền */
.hero::after{
    content:"";
    position:absolute;
    inset:0;
    background:inherit;
    background-size:cover;
    background-position:center;
    z-index:0;
    animation: zoomBg 20s ease-in-out infinite alternate;
}

@keyframes zoomBg{
    from{ transform:scale(1); }
    to{ transform:scale(1.08); }
}

/* overlay gradient cao cấp */
.hero-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(
        120deg,
        rgba(0,0,0,0.8) 20%,
        rgba(0,0,0,0.5) 50%,
        rgba(0,0,0,0.2) 100%
    );
    z-index:1;
}

/* nội dung nổi lên */
.hero-content{
    position:relative;
    z-index:2;
    animation: fadeUp 1s ease forwards;
    opacity:0;
    transform:translateY(30px);
}

/* badge */
.hero-badge{
    display:inline-block;
    padding:6px 18px;
    border-radius:50px;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(6px);
    font-size:14px;
    margin-bottom:20px;
}

/* tiêu đề */
.hero h1{
    font-size:60px;
    font-weight:800;
    line-height:1.2;
    margin-bottom:20px;
}

/* chữ gradient nổi bật */
.text-gradient{
    background:linear-gradient(135deg,#7ed957,#3bb54a);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* mô tả */
.hero p{
    font-size:20px;
    opacity:0.9;
    margin-bottom:35px;
    max-width:520px;
}

/* button group */
.hero-buttons{
    display:flex;
    align-items:center;
}

/* nút chính */
.hero-btn{
    position:relative;
    overflow:hidden;
    padding:15px 40px;
    border-radius:50px;
    font-weight:600;
    font-size:16px;
    background:linear-gradient(135deg,#3bb54a,#7ed957);
    color:white;
    text-decoration:none;
    box-shadow:0 10px 30px rgba(59,181,74,0.4);
    transition:0.4s;
}

/* hiệu ứng shine */
.hero-btn::before{
    content:"";
    position:absolute;
    top:0;
    left:-100%;
    width:100%;
    height:100%;
    background:linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.4),
        transparent
    );
    transition:0.6s;
}

.hero-btn:hover::before{
    left:100%;
}

.hero-btn:hover{
    transform:translateY(-5px);
    box-shadow:0 15px 40px rgba(59,181,74,0.6);
}

/* nút viền */
.hero-outline-btn{
    padding:15px 40px;
    border-radius:50px;
    font-weight:600;
    font-size:16px;
    border:2px solid white;
    background:transparent;
    color:white;
    margin-left:20px;
    text-decoration:none;
    transition:0.3s;
}

.hero-outline-btn:hover{
    background:white;
    color:#3bb54a;
}

/* animation text */
@keyframes fadeUp{
    to{
        opacity:1;
        transform:translateY(0);
    }
}
/* SEARCH PREMIUM */
.search-wrapper{
    display:flex;
    justify-content:center;
}

.search-box{
    position:relative;
    width:100%;
    max-width:650px;
}

.search-box input{
    width:100%;
    padding:16px 60px 16px 25px;
    border-radius:60px;
    border:none;
    outline:none;
    font-size:16px;
    background:#ffffff;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:0.3s;
}

.search-box input:focus{
    box-shadow:0 10px 35px rgba(59,181,74,0.35);
}

.search-btn{
    position:absolute;
    right:6px;
    top:50%;
    transform:translateY(-50%);
    border:none;
    border-radius:50%;
    width:50px;
    height:50px;
    background:linear-gradient(135deg,#3bb54a,#7ed957);
    color:white;
    font-size:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:0 8px 20px rgba(59,181,74,0.4);
    transition:0.3s;
}

.search-btn:hover{
    transform:translateY(-50%) scale(1.1);
    box-shadow:0 10px 25px rgba(59,181,74,0.6);
}

/* CATEGORY PREMIUM */
.category-card{
    border-radius:25px;
    transition:0.35s;
    background:white;
    padding:35px 20px;
    border:2px solid transparent;
}

.category-card:hover{
    transform:translateY(-12px);
    box-shadow:0 20px 40px rgba(0,0,0,0.1);
}

.category-icon{
    width:85px;
    height:85px;
    margin:auto;
    border-radius:50%;
    background:linear-gradient(135deg,#3bb54a,#7ed957);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:38px;
    color:white;
    box-shadow:0 10px 25px rgba(59,181,74,0.4);
    transition:0.3s;
}

.category-card.active{
    border:2px solid #3bb54a;
    background:#f1fff1;
    box-shadow:0 0 25px rgba(59,181,74,0.4);
}

.category-card.active .category-icon{
    box-shadow:0 0 30px rgba(59,181,74,0.8);
    transform:scale(1.05);
}

/* ===== PREMIUM FARM PRODUCT SECTION ===== */

.farm-section{
    background: linear-gradient(to bottom, #f8fff8, #ffffff);
    padding:80px 0;
}

/* CARD */
.product-card{
    border-radius:28px;
    overflow:hidden;
    transition:all 0.4s ease;
    position:relative;
    background:#ffffff;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
    border:1px solid #eef5ee;
   
    text-align:center;

}

.product-card:hover{
    transform:translateY(-15px);
    box-shadow:0 25px 60px rgba(0,0,0,0.12);
}

/* IMAGE */
.product-img{
    position:relative;
    overflow:hidden;
}

.product-img img{
    height:260px;
    width:100%;
    object-fit:cover;
    transition:0.6s ease;
}

.product-card:hover .product-img img{
    transform:scale(1.12);
}

/* Overlay gradient nhẹ */
.product-img::after{
    content:"";

    inset:0;
    background:linear-gradient(
        to bottom,
        rgba(0,0,0,0.05),
        rgba(0,0,0,0.25)
    );
    opacity:0;
    transition:0.5s;
   
}

.product-card:hover .product-img::after{
    opacity:1;
}

/* BADGE */
.product-badge{
    position:absolute;
    top:18px;
    left:18px;
    background:linear-gradient(135deg,#ff7b00,#ffb347);
    color:white;
    padding:6px 14px;
    font-size:12px;
    border-radius:30px;
    font-weight:700;
    letter-spacing:0.5px;
    box-shadow:0 6px 15px rgba(0,0,0,0.15);
}

/* NAME */
.product-name{
    font-size:20px;
    font-weight:800;
    color:#1b5e20;
    margin:18px 0 8px;
    line-height:1.4;
    transition:0.3s;
}

.product-card:hover .product-name{
    color:#2e7d32;
}

/* UNIT */
.text-muted.small{
    font-size:13px;
    opacity:0.8;
}

/* PRICE */
.product-price{
    font-size:20px;
    font-weight:800;
    background:linear-gradient(90deg,#2e7d32,#66bb6a);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* BUTTON */
.product-btn{
    border-radius:50px;
    font-size:14px;
    padding:10px 0;
    font-weight:600;
    transition:0.3s ease;
    letter-spacing:0.5px;
}

.product-btn.btn-success{
    background:linear-gradient(135deg,#2e7d32,#43a047);
    border:none;
}

.product-btn.btn-success:hover{
    background:linear-gradient(135deg,#1b5e20,#2e7d32);
    transform:scale(1.05);
}

.product-btn.btn-danger{
    background:linear-gradient(135deg,#c62828,#ef5350);
    border:none;
}

.product-btn.btn-danger:hover{
    background:linear-gradient(135deg,#b71c1c,#c62828);
    transform:scale(1.05);
}

/* VIEW ALL BUTTON */
.view-all-btn{
    display:inline-block;
    padding:12px 30px;
    border-radius:50px;
    background:linear-gradient(135deg,#2e7d32,#66bb6a);
    color:white;
    font-weight:600;
    text-decoration:none;
    transition:0.3s;
    box-shadow:0 8px 25px rgba(0,0,0,0.1);
}

.view-all-btn:hover{
    transform:translateY(-5px);
    box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

/* HOT DEAL PREMIUM */
.deal-section{
    padding:80px 0;
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
}

.deal-card{
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(10px);
    border-radius:30px;
    padding:50px;
    position:relative;
    overflow:hidden;
}

.deal-badge{
    position:absolute;
    top:25px;
    left:25px;
    background:linear-gradient(135deg,#ff416c,#ff4b2b);
    padding:8px 18px;
    border-radius:30px;
    font-weight:600;
    font-size:14px;
}

.deal-title{
    font-size:40px;
    font-weight:800;
}

.deal-price{
    font-size:28px;
    font-weight:700;
    color:#7ed957;
}

.deal-old-price{
    text-decoration:line-through;
    opacity:0.7;
    margin-left:10px;
}

.deal-btn{
    padding:14px 35px;
    border-radius:50px;
    font-weight:600;
    background:linear-gradient(135deg,#3bb54a,#7ed957);
    border:none;
    color:white;
    box-shadow:0 10px 30px rgba(59,181,74,0.4);
    transition:0.3s;
}

.deal-btn:hover{
    transform:translateY(-4px);
    box-shadow:0 15px 40px rgba(59,181,74,0.6);
}

.deal-img img{
    max-height:320px;
    transition:0.5s;
}

.deal-img:hover img{
    transform:scale(1.08);
}

/* countdown */
.countdown{
    display:flex;
    gap:15px;
    margin:25px 0;
}

.countdown-box{
    background:rgba(255,255,255,0.1);
    padding:15px 20px;
    border-radius:15px;
    text-align:center;
}

.countdown-box h4{
    margin:0;
    font-weight:700;
}

/* VOUCHER PREMIUM */
.voucher-section{
    background:#f8fff8;
    padding:60px 0;

    border:2px solid #d8f5d8;
    border-radius:30px;

    max-width:1330px;   /* giới hạn chiều ngang */
    margin:60px auto;   /* căn giữa */

    box-shadow:0 15px 35px rgba(59,181,74,0.1);
}

.voucher-card{
    position:relative;
    border-radius:25px;
    padding:30px;
    background:white;
    transition:0.4s;
    overflow:hidden;
    border:2px solid transparent;
}

.voucher-card{
    position:relative;
    border-radius:25px;
    padding:30px;
    background:white;
    transition:0.4s;
    overflow:hidden;

    border:2px solid #3bb54a;   /* HIỆN VIỀN LUÔN */
    box-shadow:0 10px 25px rgba(59,181,74,0.1);
}
.voucher-icon{
    font-size:50px;
    color:#3bb54a;
    margin-bottom:15px;
}

.voucher-code{
    font-size:22px;
    font-weight:700;
    color:#3bb54a;
    background:#f1fff1;
    padding:12px;
    border-radius:15px;
    letter-spacing:2px;
}

.voucher-btn{
    padding:10px 30px;
    border-radius:40px;
    font-weight:600;
    background:linear-gradient(135deg,#3bb54a,#7ed957);
    border:none;
    color:white;
    transition:0.3s;
}

.voucher-btn:hover{
    transform:scale(1.05);
    box-shadow:0 10px 25px rgba(59,181,74,0.4);
}

.voucher-saved{
    background:#e0ffe5;
    color:#28a745;
    font-weight:600;
    border-radius:40px;
    padding:10px 25px;
    border:none;
}

/* ribbon */
.voucher-ribbon{
    position:absolute;
    top:20px;
    right:-35px;
    background:#ff4b2b;
    color:white;
    padding:5px 50px;
    transform:rotate(45deg);
    font-size:12px;
    font-weight:600;
}

/* NEWSLETTER */
/* FOOTER PREMIUM */
.footer-premium{
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
    padding:70px 0 30px;
}

.footer-title{
    font-weight:700;
    margin-bottom:20px;
}

.footer-info{
    list-style:none;
    padding:0;
}

.footer-info li{
    margin-bottom:10px;
    opacity:0.9;
}

.footer-links{
    list-style:none;
    padding:0;
}

.footer-links li{
    margin-bottom:12px;
}

.footer-links a{
    text-decoration:none;
    color:white;
    opacity:0.8;
    transition:0.3s;
}

.footer-links a:hover{
    opacity:1;
    padding-left:5px;
}

.footer-form{
    display:flex;
    gap:10px;
}

.footer-form input{
    flex:1;
    padding:12px 15px;
    border-radius:30px;
    border:none;
    outline:none;
}

.footer-form button{
    padding:12px 25px;
    border:none;
    border-radius:30px;
    background:linear-gradient(135deg,#3bb54a,#7ed957);
    color:white;
    font-weight:600;
    transition:0.3s;
}

.footer-form button:hover{
    transform:scale(1.05);
}

.social-icons a{
    color:white;
    font-size:22px;
    margin-right:15px;
    transition:0.3s;
}

.social-icons a:hover{
    color:#7ed957;
    transform:scale(1.2);
}

.footer-bottom{
    opacity:0.7;
    font-size:14px;
}

/* STORY SECTION */
.story-section{
    padding:80px 0;
    background:#f4fff4;  
}

.story-title{
    font-weight:700;
    color:#2e7d32;
}

.story-card{
    position:relative;
    overflow:hidden;
    border-radius:20px;
    cursor:pointer;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    transition:0.4s;
}

.story-card img{
    width:100%;
    height:250px;
    object-fit:cover;
    transition:0.4s;
}

.story-card:hover img{
    transform:scale(1.1);
}

.story-overlay{
    position:absolute;
    bottom:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.65);
    color:white;
    padding:25px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    opacity:0;
    transition:0.4s;
    text-align:center;
}

.story-card.active .story-overlay{
    opacity:1;
}

.story-overlay h5{
    margin-bottom:15px;
    font-weight:600;
}

/* ================= FARM SECTION PREMIUM ================= */
.farm-section{
    position:relative;
    padding:100px 0;
     background:#f4fff4;
    overflow:hidden;
}

/* hiệu ứng vòng tròn mờ */
.farm-section::before{
    content:"";
    position:absolute;
    width:600px;
    height:600px;
    background:rgba(0,150,0,0.08);
    border-radius:50%;
    top:-200px;
    right:-200px;
}

/* container nổi */
.farm-section .container{
    position:relative;
    z-index:2;
    background:white;
    padding:60px;
    border-radius:40px;
    box-shadow:0 30px 70px rgba(0,0,0,0.08);
}

/* tiêu đề */
.farm-section h2{
    font-size:36px;
    font-weight:800;
    color:#1b5e20;
    position:relative;
}

.farm-section h2::after{
    content:"";
    width:120px;
    height:5px;
    background:#2e7d32;
    display:block;
    margin:15px auto 0;
    border-radius:10px;
}

.view-all-btn{
    display:inline-block;
    background:linear-gradient(135deg,#3bb54a,#7ed957);
    color:white;
    padding:12px 35px;
    border-radius:40px;
    font-weight:600;
    text-decoration:none;
    transition:0.3s;
}

.view-all-btn:hover{
    transform:translateY(-4px);
    box-shadow:0 15px 35px rgba(59,181,74,0.4);
}

/* hạt sáng */
.deal-section{
    position:relative;
    padding:80px 0;
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
    overflow:hidden;
}

/* lớp hạt */
.particles{
    position:absolute;
    inset:0;
    z-index:1;
    pointer-events:none;
}

.particles span{
    position:absolute;
    bottom:-20px;
    width:6px;
    height:6px;
    background:#7ed957;
    border-radius:50%;
    box-shadow:0 0 12px #7ed957;
    animation:floatUp 10s linear infinite;
}

@keyframes floatUp{
    0%{ bottom:-20px; opacity:0; }
    50%{ opacity:0.8; }
    100%{ bottom:100%; opacity:0; }
}

/* nội dung nổi trên */
.deal-card{
    position:relative;
    z-index:2;
}
/* ================= MOBILE RESPONSIVE ================= */

@media (max-width:768px){

/* HERO */
.hero{
    min-height:350px;
    text-align:center;
}

.hero h1{
    font-size:32px;
}

.hero p{
    font-size:15px;
}

.hero-buttons{
    flex-direction:column;
    gap:15px;
}

.hero-outline-btn{
    margin-left:0;
}

/* SEARCH */
.search-box input{
    padding:14px 50px 14px 18px;
    font-size:14px;
}

.search-btn{
    width:42px;
    height:42px;
}

/* CATEGORY */
.category-card{
    padding:25px 15px;
}

.category-icon{
    width:65px;
    height:65px;
    font-size:28px;
}

/* PRODUCT */
.product-img img{
    height:180px;
}

.product-name{
    font-size:16px;
}

.product-price{
    font-size:17px;
}

/* DEAL */
.deal-card{
    padding:30px 20px;
    text-align:center;
}

.deal-title{
    font-size:26px;
}

.deal-img img{
    max-height:200px;
    margin-top:20px;
}

/* COUNTDOWN */
.countdown{
    justify-content:center;
}

/* FARM SECTION */
.farm-section .container{
    padding:30px 20px;
}

/* VOUCHER */
.voucher-section{
    margin:30px 10px;
    padding:40px 10px;
}

.voucher-card{
    padding:25px 15px;
}

.voucher-code{
    font-size:18px;
}

/* STORY */
.story-card img{
    height:200px;
}

.story-overlay{
    padding:15px;
}

.story-overlay p{
    font-size:14px;
}

/* FOOTER */
.footer-form{
    flex-direction:column;
}

.footer-form button{
    width:100%;
}

}

/* ================= SMALL PHONE ================= */

@media (max-width:480px){

.hero h1{
    font-size:26px;
}

.hero p{
    font-size:14px;
}

.product-img img{
    height:160px;
}

.product-name{
    font-size:15px;
}

.product-price{
    font-size:16px;
}

.deal-title{
    font-size:22px;
}

}
</style>

<!-- HERO PREMIUM LUXURY -->
<section class="hero">
    <div class="hero-overlay"></div>

    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7 hero-content">

                <span class="hero-badge">
                    🌿 100% Thực phẩm Organic
                </span>

                <h1>
                    Thực phẩm sạch cho <br>
                    <span class="text-gradient">cuộc sống xanh</span>
                </h1>

                <p>
                    Rau sạch – Trái cây – Gạo cao cấp 
                    được tuyển chọn từ trang trại uy tín,
                    mang đến sức khỏe trọn vẹn cho gia đình bạn.
                </p>

                <div class="hero-buttons">
                    <a href="#products" class="hero-btn">
                        Mua ngay
                    </a>

                    <a href="#voucher-section" class="hero-outline-btn">
                        Xem ưu đãi
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>
<!-- SEARCH PREMIUM -->
<section class="py-4">
<div class="container">
<form method="GET" class="search-wrapper">

<div class="search-box">
<input type="text" 
       name="keyword"
       placeholder="🔍 Tìm kiếm rau sạch, trái cây, gạo..."
       value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">

<button type="submit" class="search-btn">
<i class="bi bi-search"></i>
</button>
</div>

</form>
</div>
</section>

<!-- CATEGORY -->
<section class="py-5">
<div class="container">
<h3 class="text-center mb-4 fw-bold">Danh mục nổi bật</h3>
<div class="row text-center">

<?php
$active_madm = isset($_GET['madm']) ? (int)$_GET['madm'] : 0;

$categories = [
    0 => ['name'=>"Tất cả",'icon'=>"bi-grid-fill"],
    1 => ['name'=>"Rau sạch",'icon'=>"bi-flower1"],
    2 => ['name'=>"Trái cây",'icon'=>"bi-apple"],
    3 => ['name'=>"Gạo",'icon'=>"bi-basket-fill"]
];

foreach($categories as $id=>$cat){
?>
<div class="col-6 col-md-3 mb-4">
<a href="?madm=<?php echo $id;?>" class="text-decoration-none text-dark">
<div class="category-card <?php if($active_madm==$id) echo 'active'; ?> text-center">

<div class="category-icon mb-3">
<i class="bi <?php echo $cat['icon'];?>"></i>
</div>

<h6 class="fw-bold"><?php echo $cat['name'];?></h6>

</div>
</a>
</div>
<?php } ?>
</div>
</div>
</section>

<!-- HOT DEAL PREMIUM -->
<section class="deal-section">
     <div class="particles">
    <span style="left:5%; animation-delay:0s;"></span>
<span style="left:15%; animation-delay:2s;"></span>
<span style="left:30%; animation-delay:4s;"></span>
<span style="left:45%; animation-delay:1s;"></span>
<span style="left:60%; animation-delay:3s;"></span>
<span style="left:75%; animation-delay:5s;"></span>
<span style="left:90%; animation-delay:2s;"></span>
</div>  
    <div class="container">
<div class="deal-card">

<span class="deal-badge">
🔥 Giảm 30%
</span>

<div class="row align-items-center">

<div class="col-md-6">

<h2 class="deal-title mb-3">
Combo Rau Sạch Gia Đình
</h2>

<p>
Tất cả rau sạch – trái cây – gạo tuyển chọn 
từ trang trại đạt chuẩn hữu cơ.
</p>

<div class="deal-price mb-3">
299.000 VNĐ
<span class="deal-old-price">
399.000 VNĐ
</span>
</div>

<div class="countdown">
<div class="countdown-box">
<h4>12</h4>
<small>Giờ</small>
</div>
<div class="countdown-box">
<h4>45</h4>
<small>Phút</small>
</div>
<div class="countdown-box">
<h4>20</h4>
<small>Giây</small>
</div>
</div>

<a href="#products" class="deal-btn">
Mua ngay
</a>

</div>

<div class="col-md-6 text-center deal-img">
<img src="assets/images/ahchinh2.jpg" class="img-fluid">
</div>

</div>
</div>
</div>
</section>

<!-- PRODUCTS -->
<section class="farm-section" id="products">
<div class="container">

<h2 class="text-center fw-bold mb-5">
Sản phẩm tươi từ trang trại
</h2>

<div class="row">

<?php
$where = " WHERE 1=1 ";

if(isset($_GET['keyword']) && $_GET['keyword'] != ""){
    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
    $where .= " AND sp.tensp LIKE '%$keyword%'";
}

if(isset($_GET['madm']) && $_GET['madm'] != "" && $_GET['madm'] != 0){
    $madm = (int)$_GET['madm'];
    $where .= " AND sp.madm = $madm";
}

/* ✅ ĐẶT IF Ở NGOÀI SQL */
if(isset($_GET['all'])){
    $limit = "";
} else {
    $limit = "LIMIT 8";
}

/* ✅ VIẾT SQL SAU KHI CÓ $limit */
$sql = "SELECT sp.*, ha.duongdan 
        FROM sanpham sp
        LEFT JOIN hinhanh_sanpham ha ON sp.masp = ha.masp
        $where
        GROUP BY sp.masp
        $limit";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
?>
<div class="col-6 col-md-3 mb-4">

<div class="product-card h-100">

<div class="product-img">

<?php
$badge = ["Mới","Hot","-10%"];
$randomBadge = $badge[array_rand($badge)];
?>

<span class="product-badge">
<?php echo $randomBadge; ?>
</span>

<?php if(isset($_SESSION['user_id'])){ ?>
    <a href="chitietsp.php?id=<?php echo $row['masp']; ?>" class="text-decoration-none">
<?php } else { ?>
    <a href="login.php" class="text-decoration-none">
<?php } ?>

   <img src="assets/images/<?php 
echo (strpos($row['duongdan'],'.')===false) 
? $row['duongdan'].'.jpg' 
: $row['duongdan']; 
?>" 
alt="<?php echo $row['tensp']; ?>">

</a>

<?php if(isset($_SESSION['user_id'])){ ?>
    <a href="chitietsp.php?id=<?php echo $row['masp']; ?>" class="text-decoration-none">
<?php } else { ?>
    <a href="login.php" class="text-decoration-none">
<?php } ?>

    <h3 class="product-name">
        <?php echo $row['tensp'];?>
    </h3>

</a>
<div class="text-muted small mb-2">
Đơn vị: <?php echo $row['donvi'];?>
</div>

<div class="product-price mb-3">
<?php echo number_format($row['gia']);?> VNĐ
</div>

<?php if(isset($_SESSION['user_id'])){ ?>
<form class="addCartForm">
    <input type="hidden" name="masp" value="<?php echo $row['masp'];?>">

<button type="submit"
class="btn btn-success w-100 product-btn">
Thêm vào giỏ
</button>
</form>
<?php } else { ?>

<button onclick="window.location='login.php';"
class="btn btn-danger w-100 product-btn">
Đăng nhập
</button>

<?php } ?>

</div>
</div>

</div>

<?php }} ?>
<div class="text-center mt-4">
<?php
    $queryString = $_GET;
?>

<?php if(!isset($_GET['all'])){ 
    $queryString['all'] = 1;
    $linkAll = '?' . http_build_query($queryString);
?>
    <a href="<?= $linkAll ?>#products" class="view-all-btn">
        Xem tất cả sản phẩm
    </a>
<?php } else { 
    unset($queryString['all']);
    $linkBack = '?' . http_build_query($queryString);
?>
    <a href="<?= $linkBack ?>#products" class="view-all-btn">
        Thu gọn
    </a>
<?php } ?>
</div>
</div>
</div>
</section>

<!-- VOUCHER PREMIUM -->
<section class="voucher-section" id="voucher-section">
<div class="container">

<h2 class="text-center fw-bold mb-5">
🎁 Ưu đãi hôm nay
</h2>

<div class="row justify-content-center g-4">

<?php
$vouchers=[
"GIAM10K"=>"Giảm 10.000đ cho đơn từ 199k",
"FREESHIP"=>"Free Ship tối đa 20k"
];

foreach($vouchers as $code=>$text){
?>

<div class="col-md-5">
<div class="voucher-card text-center">

<span class="voucher-ribbon">
HOT
</span>

<div class="voucher-icon">
<i class="bi bi-ticket-perforated-fill"></i>
</div>

<h5 class="mb-3">
<?php echo $text;?>
</h5>

<div class="voucher-code my-3">
<?php echo $code;?>
</div>

<?php if(isset($_SESSION['voucher']) && $_SESSION['voucher']==$code){ ?>

<button class="voucher-saved">
✔ Đã lưu mã
</button>

<?php } else { ?>

<form class="voucherForm">
<input type="hidden" name="voucher" value="<?php echo $code;?>">
<button type="submit" class="voucher-btn">
Lưu mã ngay
</button>
</form>

<?php } ?>

</div>
</div>

<?php } ?>

</div>
</div>
</section>

<!-- STORY SECTION -->
<section class="story-section">
<div class="container">
<h2 class="story-title text-center mb-5">🌿 Câu chuyện của Botanica</h2>

<div class="row g-4">

<!-- STORY 1 -->
<div class="col-md-4">
<div class="story-card" onclick="toggleStory(this)">
<img src="assets/images/3.jpg" alt="Trang trại">
<div class="story-overlay">
<h5>Hành trình từ nông trại</h5>
<p>
Chúng tôi bắt đầu từ những cánh đồng nhỏ, 
với mong muốn mang thực phẩm sạch và an toàn 
đến từng gia đình Việt.
</p>
</div>
</div>
</div>

<!-- STORY 2 -->
<div class="col-md-4">
<div class="story-card" onclick="toggleStory(this)">
<img src="assets/images/2.jpg" alt="Thu hoạch">
<div class="story-overlay">
<h5>Thu hoạch mỗi ngày</h5>
<p>
Rau và trái cây được thu hoạch mỗi sáng,
đảm bảo độ tươi ngon và giữ trọn dưỡng chất tự nhiên.
</p>
</div>
</div>
</div>

<!-- STORY 3 -->
<div class="col-md-4">
<div class="story-card" onclick="toggleStory(this)">
<img src="assets/images/3.jpg" alt="Giao hàng">
<div class="story-overlay">
<h5>Giao đến tận tay</h5>
<p>
Từ nông trại đến bàn ăn, chúng tôi kiểm soát
chặt chẽ từng khâu để đảm bảo chất lượng cao nhất.
</p>
</div>
</div>
</div>
</div>
</div>
</section>
<script>

document.querySelectorAll(".addCartForm").forEach(form => {

form.addEventListener("submit", function(e){

    e.preventDefault();

    let formData = new FormData(this);

    fetch("them_giohang.php",{
        method:"POST",
        body:formData
    })
    .then(res => res.text())
    .then(data => {

        let cartCount = document.getElementById("cart-count");

        if(cartCount){
            cartCount.innerText = data;
        }

    });

});

});

</script>
<script>

window.addEventListener("scroll", function(){

    let navbar = document.querySelector(".navbar");

    if(window.scrollY > 50){
        navbar.classList.add("scrolled");
    }else{
        navbar.classList.remove("scrolled");
    }

});
document.querySelectorAll(".voucherForm").forEach(form => {

form.addEventListener("submit", function(e){

    e.preventDefault();

    let formData = new FormData(this);

    fetch("save_voucher.php",{
        method:"POST",
        body:formData
    })
    .then(res => res.text())
    .then(data => {

        this.innerHTML = `
        <button class="voucher-saved">
        ✔ Đã lưu mã
        </button>
        `;

    });

});

});
</script>

<?php include("includes/footer.php"); ?>