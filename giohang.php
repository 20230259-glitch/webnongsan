<?php 
session_start();
include("config/database.php"); 

/* ===== THÊM SẢN PHẨM VÀO GIỎ ===== */

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $masp = (int)$_POST['masp'];
    $soluong = (int)$_POST['soluong'];

    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    if(isset($_SESSION['cart'][$masp])){
        $_SESSION['cart'][$masp] += $soluong;
    }else{
        $_SESSION['cart'][$masp] = $soluong;
    }

    header("Location: giohang.php");
    exit();
}

include("includes/header.php"); 
?>

<style>

/* ===== TIÊU ĐỀ ===== */
.cart-title{
    font-weight:700;
    margin-bottom:30px;
}

/* ===== ITEM ===== */
.cart-card{
    display:flex;
    align-items:center;
    justify-content:space-between;
    background:#fff;
    padding:20px;
    border-radius:18px;
    margin-bottom:20px;
    box-shadow:0 8px 25px rgba(0,0,0,0.06);
}

/* Ảnh */
.cart-img{
    width:130px;
    height:130px;
    object-fit:cover;
    border-radius:15px;
}

/* Thông tin */
.product-name{
    font-size:18px;
    font-weight:600;
}

.product-unit{
    color:#777;
    font-size:14px;
}

.product-price{
    color:#2e7d32;
    font-weight:600;
    margin-top:5px;
}

/* Số lượng */
.qty-box{
    display:flex;
    align-items:center;
    gap:15px;
}

.qty-box a{
    text-decoration:none;
    width:35px;
    height:35px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:50%;
    background:#f0f0f0;
    font-weight:bold;
    color:#333;
    transition:0.3s;
}

.qty-box a:hover{
    background:#2e7d32;
    color:white;
}

.delete-btn{
    margin-left:15px;
    color:#c62828;
    font-size:18px;
    text-decoration:none;
}

/* Tổng tiền mỗi sản phẩm */
.item-total{
    font-weight:600;
    color:#2e7d32;
    min-width:120px;
    text-align:right;
}

/* ===== SUMMARY ===== */
.summary-box{
    margin-top:40px;
    background:#f8fff8;
    padding:30px;
    border-radius:20px;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
}

.total-price{
    font-size:22px;
    color:#2e7d32;
    font-weight:700;
}
.confirm-btn{
    margin-top:20px;
    background:linear-gradient(135deg,#2e7d32,#43a047);
    color:white;
    border:none;
    padding:14px;
    border-radius:50px;
    font-weight:600;
    font-size:18px;
    text-decoration:none;
    transition:0.3s;

    width:100%;
    display:block;
    text-align:center;
}

.confirm-btn:hover{
    transform:scale(1.03);
    color:white;
}
/* ===== MOBILE ===== */

@media (max-width:768px){

.cart-card{
flex-direction:column;
align-items:flex-start;
padding:15px;
gap:10px;
}

.cart-img{
width:100%;
height:200px;
border-radius:12px;
}

.product-name{
font-size:16px;
}

.product-price{
font-size:15px;
}

.qty-box{
margin-top:5px;
}

.item-total{
text-align:left;
min-width:auto;
font-size:16px;
}

.delete-btn{
position:absolute;
right:15px;
top:15px;
font-size:20px;
}

.cart-card{
position:relative;
}

/* summary */

.summary-box{
padding:20px;
border-radius:15px;
}

.total-price{
font-size:20px;
}

/* nút đặt hàng */


}
.cart-card{
transition:0.25s;
}

.cart-card:hover{
transform:translateY(-3px);
box-shadow:0 12px 30px rgba(0,0,0,0.08);
}
.order-btn-wrap{
    width:100%;
}

.confirm-btn{
    margin-top:20px;
    background:linear-gradient(135deg,#2e7d32,#43a047);
    color:white;
    border:none;
    padding:14px;
    border-radius:50px;
    font-weight:600;
    font-size:18px;
    text-decoration:none;

    display:block;
    width:100%;
    text-align:center;

    cursor:pointer;
    position:relative;
    z-index:10;
}

.confirm-btn:hover{
    transform:scale(1.03);
    color:white;
}
</style>

<div class="container mt-5">
<h3 class="cart-title">Giỏ hàng</h3>

<?php
$total = 0;

if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){

foreach($_SESSION['cart'] as $id => $qty){

$id = (int)$id;

$sql = "
SELECT sp.*, 
       (SELECT duongdan 
        FROM hinhanh_sanpham 
        WHERE masp = sp.masp 
        LIMIT 1) as duongdan
FROM sanpham sp
WHERE sp.masp = $id
";

$result = mysqli_query($conn,$sql);
$sp = mysqli_fetch_assoc($result);

if($sp){

$tt = $sp['gia'] * $qty;
$total += $tt;
?>

<div class="cart-card">

    <!-- Ảnh -->
    <img src="assets/images/<?php 
echo (strpos($sp['duongdan'],'.')===false) 
? $sp['duongdan'].'.jpg' 
: $sp['duongdan']; 
?>" class="cart-img">

    <!-- Thông tin -->
    <div class="flex-grow-1 ms-4">
        <div class="product-name"><?php echo $sp['tensp']; ?></div>
        <div class="product-unit"><?php echo $sp['donvi']; ?></div>
        <div class="product-price">
            <?php echo number_format($sp['gia']); ?> VNĐ
        </div>
    </div>

    <!-- Số lượng -->
    <div class="qty-box me-4">
        <a onclick="updateCart(<?php echo $sp['masp']; ?>,'minus')">−</a>
        <span><?php echo $qty; ?></span>
        <a onclick="updateCart(<?php echo $sp['masp']; ?>,'plus')">+</a>
    </div>

    <!-- Tổng tiền sản phẩm -->
    <div class="item-total">
        <?php echo number_format($tt); ?> VNĐ
    </div>

    <!-- Xóa -->
    <a href="#"
        class="delete-btn"
        onclick="removeItem(<?php echo $sp['masp']; ?>)">
        🗑
    </a>

</div>

<?php
}
}
?>

<!-- ===== SUMMARY ===== -->

<div class="summary-box">

    <div class="d-flex justify-content-between mb-2">
        <span>Tạm tính</span>
        <span><?php echo number_format($total); ?> VNĐ</span>
    </div>

    <div class="d-flex justify-content-between mb-3">
        <span>Phí giao hàng</span>
        <span>20.000 VNĐ</span>
    </div>

    <hr>

    <div class="d-flex justify-content-between align-items-center">
        <strong>Tổng cộng</strong>
        <span class="total-price">
            <?php echo number_format($total + 20000); ?> VNĐ
        </span>
    </div>

<div class="order-btn-wrap">
    <a href="dat_hang.php" class="confirm-btn">
        Xác nhận đặt hàng →
    </a>
</div>

<?php
}else{
echo "<div class='alert alert-warning'>Giỏ hàng trống</div>";
}
?>

</div>
<script>

function updateCart(masp,type){

fetch(`them_giohang.php?masp=${masp}&type=${type}`)
.then(res => res.text())
.then(data => {

if(data.trim()=="success"){
location.reload();
}

});

}

function removeItem(masp){

if(confirm("Bạn có chắc muốn xóa sản phẩm này?")){

fetch(`them_giohang.php?masp=${masp}&type=remove`)
.then(res => res.text())
.then(data => {

if(data.trim()=="success"){
location.reload();
}

});

}

}

</script>
<script>
window.onload = function(){
    window.scrollTo(0,0);
}
</script>
<?php include("includes/footer.php"); ?>