<?php
session_start();
include("config/database.php");

/* ================== KIỂM TRA ĐĂNG NHẬP ================== */
if(!isset($_SESSION['user_id'])){
    die("Bạn chưa đăng nhập!");
}

$makh = $_SESSION['user_id'];

/* ================== XỬ LÝ ĐẶT HÀNG ================== */
if(isset($_POST['hoten'])){

    $hoten  = trim($_POST['hoten']);
    $sdt    = trim($_POST['sdt']);
    $diachi = trim($_POST['diachi']);

    if(empty($hoten) || empty($sdt) || empty($diachi)){
        die("Vui lòng nhập đầy đủ thông tin!");
    }

    if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
        die("Giỏ hàng đang trống!");
    }
    

    /* ================== TÍNH TIỀN HÀNG ================== */
    $total = 0;

    foreach($_SESSION['cart'] as $masp => $soluong){
        $masp = (int)$masp;

        $sp = mysqli_fetch_assoc(
            mysqli_query($conn,"SELECT gia FROM sanpham WHERE masp=$masp")
        );

        $total += $sp['gia'] * $soluong;
    }

    /* ================== SHIP & VOUCHER ================== */
    $phiship  = 20000;
    $giamship = 0;
    $giamtienhang = 0;

    if(isset($_SESSION['voucher'])){

        if($_SESSION['voucher'] == "GIAM10K" && $total >= 199000){
            $giamtienhang = 10000;
        }

        if($_SESSION['voucher'] == "GIAM10KSHIP"){
            $giamship = 10000;
        }

        if($_SESSION['voucher'] == "GIAM20KSHIP"){
            $giamship = 20000;
        }
    }

    if($giamtienhang > $total){
        $giamtienhang = $total;
    }

    if($giamship > $phiship){
        $giamship = $phiship;
    }

    $phiship_sau_giam = $phiship - $giamship;
    $tongthanhtoan = ($total - $giamtienhang) + $phiship_sau_giam;

    /* ================== LƯU ĐƠN HÀNG ================== */
    $ngaydat = date("Y-m-d H:i:s");
    $trangthai = "Chờ xác nhận";

    $insertDon = mysqli_query($conn,
        "INSERT INTO donhang(makh,tongtien,trangthai,diachi_giao,ngaydat)
         VALUES('$makh','$tongthanhtoan','$trangthai','$diachi','$ngaydat')"
    );

    if(!$insertDon){
        die("Lỗi thêm đơn hàng: " . mysqli_error($conn));
    }

    $madh = mysqli_insert_id($conn);
    /* ================== LƯU THANH TOÁN ================== */

    $phuongthuc = "COD";
    $trangthai_tt = "Chưa thanh toán";

    $insertTT = mysqli_query($conn,
        "INSERT INTO thanhtoan(madh,phuongthuc,trangthai,ngaythanhtoan)
        VALUES('$madh','$phuongthuc','$trangthai_tt',NOW())"
    );

    if(!$insertTT){
        die("Lỗi thêm thanh toán: " . mysqli_error($conn));
    }

    /* ================== LƯU CHI TIẾT ĐƠN ================== */
    foreach($_SESSION['cart'] as $masp => $soluong){

    $masp = (int)$masp;

    $sp = mysqli_fetch_assoc(
        mysqli_query($conn,"SELECT * FROM sanpham WHERE masp=$masp")
    );

    /* Kiểm tra tồn kho */
    if($sp['soluong'] < $soluong){
        die("Sản phẩm ".$sp['tensp']." không đủ số lượng trong kho!");
    }

    /* Lưu chi tiết đơn */
    mysqli_query($conn,"
        INSERT INTO chitiet_donhang(madh,masp,soluong,dongia)
        VALUES('$madh','$masp','$soluong','".$sp['gia']."')
    ");

    /* Cập nhật kho và lượt mua */
    mysqli_query($conn,"
        UPDATE sanpham
        SET
            soluong = soluong - $soluong,
            luotmua = IFNULL(luotmua,0) + $soluong
        WHERE masp = '$masp'
    ");
}

    /* ================== XÓA GIỎ HÀNG ================== */
    unset($_SESSION['cart']);
    unset($_SESSION['voucher']);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Đặt hàng thành công</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:#f4f8f4;
}
.success-box{
    max-width:650px;
    margin:100px auto;
    background:white;
    padding:50px;
    border-radius:25px;
    box-shadow:0 15px 40px rgba(0,0,0,0.1);
    text-align:center;
}
.success-icon{
    font-size:70px;
    color:#19c37d;
}
.price-box{
    margin-top:20px;
    text-align:left;
}
.total-final{
    font-size:22px;
    font-weight:bold;
    color:#19c37d;
}
</style>
</head>
<body>

<div class="success-box">
    <div class="success-icon">✔</div>
    <h3 class="mt-3">Đặt hàng thành công!</h3>
    <p>Cảm ơn bạn đã mua hàng 🌿</p>

    <div class="price-box">
        <p>Tiền hàng: <?php echo number_format($total); ?> đ</p>

        <?php if($giamtienhang > 0){ ?>
            <p class="text-success">
                Giảm tiền hàng: - <?php echo number_format($giamtienhang); ?> đ
            </p>
        <?php } ?>

        <p>Phí ship: <?php echo number_format($phiship); ?> đ</p>

        <?php if($giamship > 0){ ?>
            <p class="text-success">
                Giảm phí ship: - <?php echo number_format($giamship); ?> đ
            </p>
        <?php } ?>

        <hr>

        <p class="total-final">
            Tổng thanh toán: <?php echo number_format($tongthanhtoan); ?> đ
        </p>
    </div>

    <a href="index.php" class="btn btn-success mt-4 px-4 rounded-pill">
        Về trang chủ
    </a>
</div>

</body>
</html>

<?php
}else{
    echo "Truy cập không hợp lệ!";
}
?>