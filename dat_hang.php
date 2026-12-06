
<?php
session_start();
include("config/database.php");

/* ===== XỬ LÝ ĐẶT HÀNG ===== */
if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(!isset($_SESSION['makh'])){
        echo "<script>alert('Vui lòng đăng nhập!');window.location='login.php';</script>";
        exit();
    }

    if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
        echo "<script>alert('Giỏ hàng trống!');window.location='giohang.php';</script>";
        exit();
    }

    $makh = $_SESSION['makh'];
    $hoten = $_POST['hoten'];
    $sdt = $_POST['sdt'];
    $diachi = $_POST['diachi'];

    /* ===== PHƯƠNG THỨC THANH TOÁN ===== */
    $phuongthuc = $_POST['phuongthuc'];

    $ngaydat = date("Y-m-d H:i:s");
    $trangthai = "Chờ xác nhận";

    $total = 0;

    // ===== TÍNH TIỀN HÀNG =====
    foreach($_SESSION['cart'] as $masp => $soluong){
        $masp = (int)$masp;
        $sp = mysqli_fetch_assoc(
            mysqli_query($conn,"SELECT * FROM sanpham WHERE masp=$masp")
        );
        $total += $sp['gia'] * $soluong;
    }

    // ===== TÍNH SHIP + VOUCHER =====
    $phiship = 20000;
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

   // ===== THÊM ĐƠN HÀNG =====
    $sql = "INSERT INTO donhang(makh, ngaydat, tongtien)
    VALUES('$makh',NOW(),'$tongthanhtoan')";
    mysqli_query($conn,$sql);

    // ===== LẤY MÃ ĐƠN =====
    $madh = mysqli_insert_id($conn);

    // ===== TRẠNG THÁI THANH TOÁN =====
    if($phuongthuc == "COD"){
        $trangthai_tt = "Chưa thanh toán";
    }else{
        $trangthai_tt = "Chờ chuyển khoản";
    }

    // ===== THÊM THANH TOÁN =====
    $sql_tt = "INSERT INTO thanhtoan(madh, phuongthuc, trangthai, ngaythanhtoan)
    VALUES('$madh','$phuongthuc','$trangthai_tt',NOW())";
    mysqli_query($conn,$sql_tt);

    // ===== THÊM CHI TIẾT ĐƠN =====
foreach($_SESSION['cart'] as $masp => $soluong){

    $masp = (int)$masp;

    $sp = mysqli_fetch_assoc(
        mysqli_query($conn,"SELECT * FROM sanpham WHERE masp=$masp")
    );

    if($sp['soluong'] < $soluong){
        echo "<script>
        alert('Sản phẩm ".$sp['tensp']." không đủ số lượng trong kho!');
        window.location='giohang.php';
        </script>";
        exit();
    }

    mysqli_query($conn,"INSERT INTO chitiet_donhang
    (madh, masp, soluong, dongia)
    VALUES('$madh','$masp','$soluong','".$sp['gia']."')");

    $update = mysqli_query($conn,"
    UPDATE sanpham 
    SET 
        soluong = soluong - $soluong,
        luotmua = IFNULL(luotmua,0) + $soluong
    WHERE masp = '$masp'
    ");

    if(!$update){
        die("Lỗi update: ".mysqli_error($conn));
    }

}

    unset($_SESSION['cart']);
    unset($_SESSION['voucher']);

    echo "<script>
    alert('Đặt hàng thành công!');
    window.location='index.php';
    </script>";
    exit();
}

include("includes/header.php");

if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    echo "<h3 class='text-center mt-5 text-danger'>Giỏ hàng trống!</h3>";
    include("includes/footer.php");
    exit();
}

$total = 0;
$phiship = 20000;
$giamship = 0;
$giamtienhang = 0;
?>

<div class="container mt-5">
<div class="row">

    <!-- BÊN TRÁI -->
    <div class="col-md-6">
        <div class="card p-4 shadow rounded-4">
            <h4 class="mb-4">🚚 Thông tin giao hàng</h4>

    <form action="checkout.php" method="POST">

        <div class="mb-3">
            <label>Họ và tên</label>
            <input type="text" name="hoten" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Số điện thoại</label>
            <input type="text" name="sdt" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Địa chỉ giao hàng</label>
            <textarea name="diachi" class="form-control" rows="3" required></textarea>
        </div>

        <!-- PHƯƠNG THỨC THANH TOÁN -->
        <div class="mb-3">
            <label>Phương thức thanh toán</label><br>

            <input type="radio" name="phuongthuc" value="COD" checked onclick="anBank()">
            Thanh toán khi nhận hàng (COD)

            <br>

            <input type="radio" name="phuongthuc" value="BANK" onclick="hienBank()">
            Chuyển khoản ngân hàng

            <!-- THÔNG TIN NGÂN HÀNG -->
            <div id="bankinfo" class="mt-3 p-3 border rounded bg-light" style="display:none">

                <b>Thông tin chuyển khoản</b><br>

                Ngân hàng: <b>Vietcombank</b><br>
                Chủ tài khoản: <b>NONG SAN SHOP</b><br>
                Số tài khoản: <b>123456789</b><br>
                Nội dung chuyển khoản: <b>Thanh toán đơn hàng</b>

            </div>
        </div>

        <button type="submit" class="btn btn-success w-100 rounded-pill mt-3">
            Xác nhận đặt hàng
        </button>

    </form>
</div>

<script>
function hienBank(){
    document.getElementById("bankinfo").style.display="block";
}

function anBank(){
    document.getElementById("bankinfo").style.display="none";
}
</script>

    </div>

    <!-- BÊN PHẢI -->
    <div class="col-md-6">
        <div class="card p-4 shadow rounded-4">
            <h4 class="mb-4">🛒 Sản phẩm đã chọn</h4>

<?php
foreach($_SESSION['cart'] as $masp => $soluong){
    $masp = (int)$masp;
    $sp = mysqli_fetch_assoc(
        mysqli_query($conn,"SELECT * FROM sanpham WHERE masp=$masp")
    );

    $thanhtien = $sp['gia'] * $soluong;
    $total += $thanhtien;
?>

<div class="d-flex justify-content-between mb-3 border-bottom pb-2">
    <div>
        <strong><?php echo $sp['tensp']; ?></strong><br>
        SL: <?php echo $soluong; ?>
    </div>
    <div class="text-success fw-bold">
        <?php echo number_format($thanhtien); ?> VNĐ
    </div>
</div>

<?php } ?>

<?php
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
?>

<hr>

<div class="d-flex justify-content-between">
    <span>Tiền hàng:</span>
    <span><?php echo number_format($total); ?> VNĐ</span>
</div>

<?php if($giamtienhang > 0){ ?>
<div class="d-flex justify-content-between text-success">
    <span>Giảm tiền hàng:</span>
    <span>- <?php echo number_format($giamtienhang); ?> VNĐ</span>
</div>
<?php } ?>

<div class="d-flex justify-content-between">
    <span>Phí ship:</span>
    <span><?php echo number_format($phiship); ?> VNĐ</span>
</div>

<?php if($giamship > 0){ ?>
<div class="d-flex justify-content-between text-success">
    <span>Giảm phí ship:</span>
    <span>- <?php echo number_format($giamship); ?> VNĐ</span>
</div>
<?php } ?>

<hr>

<h5 class="text-end text-success fw-bold">
    Tổng thanh toán: <?php echo number_format($tongthanhtoan); ?> VNĐ
</h5>

        </div>
    </div>

</div>
</div>

<?php include("includes/footer.php"); ?>

