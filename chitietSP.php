<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

include("config/database.php");

if(!isset($_GET['id'])){
    echo "<div class='container mt-5 alert alert-danger'>Không tìm thấy sản phẩm.</div>";
    exit();
}

$id = (int)$_GET['id'];
$makh = $_SESSION['user_id'];

include("includes/header.php");

$id = (int)$_GET['id'];

/* ===== FIX ẢNH ===== */

function fixImg($img){
    if(!$img) return "no-image.jpg";
    if(strpos($img,'.') === false){
        return $img.".jpg";
    }
    return $img;
}

$makh = $_SESSION['user_id'];
/* ================= KIỂM TRA ĐÃ MUA SẢN PHẨM CHƯA ================= */

$sql_check_buy = "
SELECT *
FROM donhang dh
JOIN chitiet_donhang ct ON dh.madh = ct.madh
WHERE dh.makh = $makh
AND ct.masp = $id
LIMIT 1
";

$result_check_buy = mysqli_query($conn,$sql_check_buy);
$da_mua = mysqli_num_rows($result_check_buy) > 0;

/* ================= KIỂM TRA ĐÃ ĐÁNH GIÁ CHƯA ================= */

$makh = $_SESSION['user_id'];

$sql_check = "
SELECT * 
FROM danhgia
WHERE masp = $id AND makh = $makh
";

$result_check = mysqli_query($conn,$sql_check);
$my_review = mysqli_fetch_assoc($result_check);

/* ================= XỬ LÝ GỬI ĐÁNH GIÁ ================= */

if(isset($_POST['submit_danhgia'])){

if(!$da_mua){
    echo "<script>alert('Bạn phải mua sản phẩm này mới được đánh giá');</script>";
}else{

    $sosao = (int)$_POST['sosao'];
    $binhluan = mysqli_real_escape_string($conn,$_POST['binhluan']);
    $makh = $_SESSION['user_id'];

    if($my_review){

        $sql = "
        UPDATE danhgia
        SET sosao = $sosao,
            binhluan = '$binhluan',
            ngay = NOW()
        WHERE masp = $id AND makh = $makh
        ";

    }else{

        $sql = "
        INSERT INTO danhgia(masp,makh,sosao,binhluan,ngay)
        VALUES ($id,$makh,$sosao,'$binhluan',NOW())
        ";

    }

    mysqli_query($conn,$sql);

    header("Location: chitietsp.php?id=".$id);
    exit();
}
}
/* ================= LẤY SẢN PHẨM ================= */

$sql = "SELECT * FROM sanpham WHERE masp=$id";
$result = mysqli_query($conn,$sql);
$sp = mysqli_fetch_assoc($result);

if(!$sp){
    echo "<div class='container mt-5 alert alert-danger'>Sản phẩm không tồn tại.</div>";
    include("includes/footer.php");
    exit();
}

/* ================= TÍNH RATING ================= */

$sql_rating = "
SELECT AVG(sosao) as sao_tb, COUNT(*) as tong_dg
FROM danhgia
WHERE masp=$id
";

$result_rating = mysqli_query($conn,$sql_rating);
$rating = mysqli_fetch_assoc($result_rating);

$sao_tb = $rating['sao_tb'] ? round($rating['sao_tb'],1) : 0;
$tong_dg = $rating['tong_dg'];

/* ================= LẤY ẢNH ================= */

$sql_img = "SELECT duongdan FROM hinhanh_sanpham WHERE masp=$id";
$result_img = mysqli_query($conn,$sql_img);

$images = [];

while($row = mysqli_fetch_assoc($result_img)){
    $images[] = $row['duongdan'];
}

$totalImages = count($images);
$currentIndex = isset($_GET['img']) ? (int)$_GET['img'] : 0;

if($currentIndex < 0) $currentIndex = 0;
if($currentIndex >= $totalImages && $totalImages>0) $currentIndex = 0;

$prev = ($currentIndex - 1 < 0) ? $totalImages-1 : $currentIndex-1;
$next = ($currentIndex + 1 >= $totalImages) ? 0 : $currentIndex+1;
?>
<style>

/* ===== THUMBNAIL ẢNH ===== */

.thumb-img{
width:70px;
height:70px;
object-fit:cover;
border-radius:8px;
border:2px solid #ddd;
opacity:0.7;
transition:0.3s;
}

.thumb-img:hover{
opacity:1;
transform:scale(1.05);
}

.thumb-active{
border:3px solid #28a745 !important;
opacity:1 !important;
}

/* ===== MOBILE ===== */

@media (max-width:768px){

/* container nhỏ lại */
.container{
padding-left:15px;
padding-right:15px;
}

/* ảnh sản phẩm */
.product-main-img{
max-height:260px !important;
width:100%;
object-fit:cover;
}

/* thumbnail */
.thumb-img{
width:55px;
height:55px;
}

/* tiêu đề */
.product-title{
font-size:22px;
}

/* giá */
.product-price{
font-size:22px !important;
}

/* số lượng */
.input-group{
max-width:100% !important;
}

/* nút giỏ hàng */
.btn-add-cart{
width:100%;
margin-top:10px;
}

/* form đánh giá */
.review-form select{
width:100% !important;
}

/* sản phẩm liên quan */
.related-product{
margin-bottom:15px;
}

/* card */
.card{
border-radius:12px;
}

/* ảnh card */
.card-img-top{
height:160px !important;
}

}

/* MOBILE RẤT NHỎ */

@media (max-width:480px){

.product-title{
font-size:20px;
}

.product-price{
font-size:20px !important;
}

.thumb-img{
width:48px;
height:48px;
}

}

</style>
<div class="container py-5">
<div class="row">

<!-- ẢNH -->

<div class="col-md-6">

<?php if($totalImages>0){ ?>

<div class="position-relative text-center">

<img src="assets/images/<?php echo fixImg($images[$currentIndex]); ?>"
class="img-fluid rounded shadow"
style="max-height:400px">

<a href="?id=<?php echo $id ?>&img=<?php echo $prev ?>"
class="btn btn-light position-absolute top-50 start-0 translate-middle-y shadow">❮</a>

<a href="?id=<?php echo $id ?>&img=<?php echo $next ?>"
class="btn btn-light position-absolute top-50 end-0 translate-middle-y shadow">❯</a>

</div>

<div class="d-flex justify-content-center mt-3 gap-2 flex-wrap">

<?php for($i=0;$i<$totalImages;$i++){ ?>

<a href="?id=<?php echo $id ?>&img=<?php echo $i ?>">

<img src="assets/images/<?php echo fixImg($images[$i]); ?>"
style="width:70px;height:70px;object-fit:cover;border-radius:8px;
<?php if($i==$currentIndex){ ?>
border:3px solid #28a745;
<?php }else{ ?>
border:2px solid #ddd;opacity:0.6;
<?php } ?>">

</a>

<?php } ?>

</div>

<?php } ?>

</div>

<!-- THÔNG TIN -->

<div class="col-md-6">

<h2 class="fw-bold"><?php echo $sp['tensp']; ?></h2>

<div class="text-success fs-3 fw-bold mb-2">
<?php echo number_format($sp['gia']); ?> VNĐ
</div>

<div class="mb-3">
<span class="text-warning">
<?php
for($i=1;$i<=floor($sao_tb);$i++){
echo "⭐";
}
?>
</span>

<span class="text-muted">
(<?php echo $sao_tb ?>/5 - <?php echo $tong_dg ?> đánh giá)
</span>
</div>

<div class="mb-2 text-muted">
Đơn vị: <?php echo $sp['donvi']; ?>
</div>

<div class="mb-3">
Tồn kho: <b><?php echo $sp['soluong']; ?></b>
</div>

<hr>

<p>
<?php echo !empty($sp['mota']) ? $sp['mota'] : "Sản phẩm chất lượng cao."; ?>
</p>

<?php if($sp['soluong']>0){ ?>

<form method="POST" action="giohang.php">

<input type="hidden" name="masp" value="<?php echo $sp['masp']; ?>">

<div class="input-group mb-3" style="max-width:200px">

<button type="button" class="btn btn-outline-secondary"
onclick="this.parentNode.querySelector('input').stepDown()">-</button>

<input type="number" name="soluong"
value="1"
min="1"
max="<?php echo $sp['soluong']; ?>"
class="form-control text-center">

<button type="button" class="btn btn-outline-secondary"
onclick="this.parentNode.querySelector('input').stepUp()">+</button>

</div>

<button type="submit" class="btn btn-success btn-lg">
Thêm vào giỏ hàng
</button>

</form>

<?php } ?>

</div>
</div>
</div>

<!-- ================= ĐÁNH GIÁ ================= -->

<div class="container">

<hr class="my-5">

<h4>Đánh giá sản phẩm</h4>

<?php if($da_mua){ ?>

<form method="POST" class="mb-4">

<select name="sosao" class="form-select w-25 mb-2">

<?php
$selected_sao = $my_review ? $my_review['sosao'] : 5;

for($i=5;$i>=1;$i--){
?>

<option value="<?php echo $i ?>"
<?php if($selected_sao==$i) echo "selected"; ?>>

<?php echo str_repeat("⭐",$i); ?>

</option>

<?php } ?>

</select>

<textarea name="binhluan"
class="form-control mb-2"
placeholder="Nhập đánh giá..."
required><?php echo $my_review ? $my_review['binhluan'] : ""; ?></textarea>

<button type="submit"
name="submit_danhgia"
class="btn btn-success">

<?php echo $my_review ? "Cập nhật đánh giá" : "Gửi đánh giá"; ?>

</button>

</form>

<?php } else { ?>

<div class="alert alert-warning">
Bạn cần mua sản phẩm này trước khi đánh giá.
</div>

<?php } ?>

<?php

$sql_danhgia = "
SELECT dg.*, nd.hoten
FROM danhgia dg
LEFT JOIN nguoidung nd ON dg.makh = nd.makh
WHERE dg.masp = $id
ORDER BY dg.ngay DESC
";

$result_danhgia = mysqli_query($conn,$sql_danhgia);

if(mysqli_num_rows($result_danhgia) == 0){
echo "<p class='text-muted'>Chưa có đánh giá nào.</p>";
}

while($dg = mysqli_fetch_assoc($result_danhgia)){
?>

<div class="border p-3 mb-3 rounded">

<div class="text-warning mb-1">

<?php
for($i=1;$i<=5;$i++){
echo ($i <= $dg['sosao']) ? "⭐" : "☆";
}
?>

</div>

<p><?php echo htmlspecialchars($dg['binhluan']); ?></p>

<small class="text-muted">
<?php echo $dg['hoten']; ?> • <?php echo $dg['ngay']; ?>
</small>

</div>

<?php } ?>

</div>

<!-- ================= SẢN PHẨM TƯƠNG TỰ ================= -->

<div class="container">

<hr class="my-5">

<h4 class="mb-4">Sản phẩm tương tự</h4>

<div class="row">

<?php

$madm = $sp['madm'];

$sql1 = "
SELECT * FROM sanpham
WHERE madm = $madm
AND masp != $id
LIMIT 4
";

$result1 = mysqli_query($conn,$sql1);

while($lq = mysqli_fetch_assoc($result1)){

$masp_lq = $lq['masp'];

$sql_img_lq = "SELECT duongdan FROM hinhanh_sanpham WHERE masp=$masp_lq LIMIT 1";
$result_img_lq = mysqli_query($conn,$sql_img_lq);
$img_lq = mysqli_fetch_assoc($result_img_lq);
?>

<div class="col-md-3 mb-4">

<div class="card h-100 shadow-sm">

<img src="assets/images/<?php echo fixImg($img_lq['duongdan'] ?? null); ?>"
class="card-img-top"
style="height:200px;object-fit:cover">

<div class="card-body text-center">

<h6><?php echo $lq['tensp']; ?></h6>

<div class="text-success fw-bold mb-2">
<?php echo number_format($lq['gia']); ?> VNĐ
</div>

<div class="text-muted small mb-2">
<?php echo $lq['donvi']; ?>
</div>

<a href="chitietsp.php?id=<?php echo $masp_lq; ?>"
class="btn btn-sm btn-outline-success">

Xem chi tiết

</a>

</div>

</div>

</div>

<?php } ?>

</div>
</div>
<script>
window.onload = function(){
    window.scrollTo(0,0);
}
</script>

<?php include("includes/footer.php"); ?>

