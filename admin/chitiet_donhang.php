<?php
include("../config/database.php");

if(!isset($_GET['id'])){
    echo "Không tìm thấy đơn hàng";
    exit();
}

$madh = $_GET['id'];

$sql_dh = mysqli_query($conn,"
SELECT dh.*, nd.hoten, nd.email, nd.sdt
FROM donhang dh
JOIN nguoidung nd ON dh.makh = nd.makh
WHERE dh.madh='$madh'
");

$donhang = mysqli_fetch_assoc($sql_dh);

if(!$donhang){
    echo "Không tìm thấy đơn hàng!";
    exit();
}
$sql_ct = mysqli_query($conn,"
SELECT sp.tensp, sp.donvi, ct.soluong, ct.dongia
FROM chitiet_donhang ct
JOIN sanpham sp ON sp.masp = ct.masp
WHERE ct.madh='$madh'
");
?>
<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Chi Tiết Đơn Hàng</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
box-sizing:border-box;
font-family:Arial;
}

.container{
width:1000px;
margin:40px auto;
}

.card{
background:rgba(255, 255, 255, 0.65);
border-radius:10px;
box-shadow:0 4px 10px rgba(0,0,0,0.08);
padding:25px;
margin-bottom:20px;
}

.title{
font-size:22px;
font-weight:bold;
color:#2e7d32;
margin-bottom:15px;
}

.info{
display:grid;
grid-template-columns:1fr 1fr;
gap:10px;
}

.info p{
margin:5px 0;
font-size:15px;
}

table{
width:100%;
border-collapse:collapse;
margin-top:15px;
}

table th{
background:#2e7d32;
color:white;
padding:10px;
}

table td{
padding:10px;
border-bottom:1px solid #eee;
text-align:center;
}

table tr:hover{
background:#f1f8f4;
}

.total{
font-size:18px;
font-weight:bold;
color:#e53935;
}

.btn{
display:inline-block;
margin-top:15px;
padding:10px 16px;
background:#2e7d32;
color:white;
text-decoration:none;
border-radius:6px;
transition:0.2s;
}

.btn:hover{
background:#1b5e20;
}

.icon{
color:#2e7d32;
margin-right:5px;
}
body{
margin:0;
font-family:Arial;
background: linear-gradient(10deg,#1b5e20,#43a047,#81c784);
min-height:100vh;
}


</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="title">
<i class="fa-solid fa-receipt icon"></i>
Chi Tiết Đơn Hàng <?php echo $madh ?>
</div>

<div class="info">

<p><b><i class="fa-solid fa-user icon"></i>Khách:</b> <?php echo $donhang['hoten'] ?></p>

<p><b><i class="fa-solid fa-envelope icon"></i>Email:</b> <?php echo $donhang['email'] ?></p>

<p><b><i class="fa-solid fa-phone icon"></i>SĐT:</b> <?php echo $donhang['sdt'] ?></p>

<p><b><i class="fa-solid fa-location-dot icon"></i>Địa chỉ:</b> <?php echo $donhang['diachi_giao'] ?></p>

<p><b><i class="fa-solid fa-calendar icon"></i>Ngày đặt:</b> <?php echo $donhang['ngaydat'] ?></p>

<p><b><i class="fa-solid fa-box icon"></i>Trạng thái:</b> <?php echo $donhang['trangthai'] ?></p>

<p><b>Tổng tiền đơn:</b> <?php echo number_format($donhang['tongtien']); ?> đ</p>

</div>

</div>


<div class="card">

<div class="title">
<i class="fa-solid fa-cart-shopping icon"></i>
Sản Phẩm Trong Đơn
</div>

<table>

<tr>
<th>STT</th>
<th>Sản phẩm</th>
<th>Đơn giá</th>
<th>Số lượng</th>
<th>Đơn vị</th>
<th>Thành tiền</th>
</tr>

<?php

$i=1;
$tong=0;

while($row=mysqli_fetch_assoc($sql_ct)){

$thanhtien=$row['dongia']*$row['soluong'];
$tong+=$thanhtien;

?>

<tr>

<td><?php echo $i++ ?></td>

<td><?php echo $row['tensp'] ?></td>

<td><?php echo number_format($row['dongia']) ?> đ</td>

<td><?php echo $row['soluong'] ?></td>

<td><?php echo $row['donvi'] ?></td>

<td><?php echo number_format($thanhtien) ?> đ</td>

</tr>

<?php } ?>
<?php
$status = $donhang['trangthai'];

if($status == "Hoàn thành"){
    echo "<span style='color:green;font-weight:bold;'>$status</span>";
}
elseif($status == "Đang giao"){
    echo "<span style='color:orange;font-weight:bold;'>$status</span>";
}
else{
    echo "<span style='color:red;font-weight:bold;'>$status</span>";
}
?>

<tr>

<td colspan="5"><b>Tổng tiền</b></td>

<td class="total"><?php echo number_format($tong) ?> đ</td>

</tr>

</table>

<a class="btn" href="ql_donhang.php">
<i class="fa-solid fa-arrow-left"></i> Quay lại
</a>

</div>

</div>

</body>
</html>