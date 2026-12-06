<?php
session_start();
include("config/database.php");

if(!isset($_GET['id'])){
echo "Không có đơn hàng";
exit();
}

$madh=$_GET['id'];

/* HỦY ĐƠN */

if(isset($_GET['huy'])){

/* LẤY SẢN PHẨM TRONG ĐƠN */

$sp=mysqli_query($conn,"SELECT masp,dongia FROM chitiet_donhang WHERE madh='$madh'");

while($row=mysqli_fetch_assoc($sp)){

$masp=$row['masp'];

/* TRẢ LẠI SỐ LƯỢNG */

mysqli_query($conn,"
UPDATE sanpham 
SET soluong = soluong + 1 
WHERE masp='$masp'
");

}

/* CẬP NHẬT TRẠNG THÁI */

mysqli_query($conn,"
UPDATE donhang 
SET trangthai='Đã hủy'
WHERE madh='$madh'
");

echo "<script>
alert('Đơn hàng đã được hủy');
location='taikhoan.php';
</script>";

}


/* LẤY THÔNG TIN ĐƠN */

$sql="SELECT donhang.*,nguoidung.hoten,nguoidung.email,
nguoidung.sdt,nguoidung.diachi
FROM donhang
LEFT JOIN nguoidung ON donhang.makh=nguoidung.makh
WHERE donhang.madh='$madh'";

$dh=mysqli_query($conn,$sql);
$donhang=mysqli_fetch_assoc($dh);


/* LẤY SẢN PHẨM */

$sqlsp="SELECT chitiet_donhang.*,sanpham.tensp,sanpham.donvi
FROM chitiet_donhang
LEFT JOIN sanpham ON chitiet_donhang.masp=sanpham.masp
WHERE madh='$madh'";

$sp=mysqli_query($conn,$sqlsp);

?>

<?php include("includes/header.php"); ?>

<style>

body{
background:#2e7d32;
font-family:Segoe UI;
}
.container{
max-width:900px;
margin:40px auto;
padding:0 15px;
}

.box{
background:#c8d9c8;
padding:25px;
border-radius:12px;
margin-bottom:25px;
}

.title{
font-size:22px;
font-weight:bold;
color:#1b5e20;
margin-bottom:15px;
}

.info{
display:grid;
grid-template-columns:1fr 1fr;
gap:10px;
margin-top:10px;
}

table{
width:100%;
border-collapse:collapse;
margin-top:15px;
}

th{
background:#2e7d32;
color:white;
padding:10px;
}

td{
padding:10px;
text-align:center;
background:#e7efe7;
}

.total{
font-size:18px;
color:red;
font-weight:bold;
text-align:right;
}

.btn{
background:#2e7d32;
color:white;
padding:8px 15px;
border-radius:6px;
text-decoration:none;
}

.btn-huy{
background:red;
color:white;
padding:8px 15px;
border-radius:6px;
text-decoration:none;
margin-left:10px;
}

.status{
color:red;
font-weight:bold;
}
/* ===== MOBILE ===== */

@media (max-width:768px){

body{
background:#2e7d32;
}

/* container */
.container{
margin:20px auto;
}

/* box */
.box{
padding:18px;
border-radius:10px;
}

/* title */
.title{
font-size:18px;
}

/* info grid */
.info{
grid-template-columns:1fr;
font-size:14px;
}

/* bảng scroll */
.table-wrap{
overflow-x:auto;
}

/* table */
table{
min-width:600px;
}

/* cell */
td,th{
font-size:14px;
padding:8px;
}

/* tổng tiền */
.total{
font-size:16px;
}

/* buttons */
.btn,
.btn-huy{
display:block;
width:100%;
text-align:center;
margin-top:10px;
padding:10px;
}

}
</style>


<div class="container">


<div class="box">

<div class="title">📦 Chi Tiết Đơn Hàng <?php echo $donhang['madh']; ?></div>

<div class="info">

<div><b>👤 Khách:</b> <?php echo $donhang['hoten']; ?></div>

<div><b>✉ Email:</b> <?php echo $donhang['email']; ?></div>

<div><b>📞 SĐT:</b> <?php echo $donhang['sdt']; ?></div>

<div><b>📍 Địa chỉ:</b> <?php echo $donhang['diachi_giao']; ?></div>

<div><b>📅 Ngày đặt:</b> <?php echo $donhang['ngaydat']; ?></div>

<div><b>📦 Trạng thái:</b>
<span class="status"><?php echo $donhang['trangthai']; ?></span>
</div>

</div>

<p><b>Tổng tiền đơn:</b> <?php echo number_format($donhang['tongtien']); ?> đ</p>

</div>


<div class="box">

<div class="title">🛒 Sản Phẩm Trong Đơn</div>

<div class="table-wrap">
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

$stt=1;
$tong=0;

while($row=mysqli_fetch_assoc($sp)){

$thanhtien=$row['dongia'];
$tong+=$thanhtien;

?>

<tr>

<td><?php echo $stt++; ?></td>

<td><?php echo $row['tensp']; ?></td>

<td><?php echo number_format($row['dongia']); ?> đ</td>

<td>1</td>

<td><?php echo $row['donvi']; ?></td>

<td><?php echo number_format($thanhtien); ?> đ</td>

</tr>

<?php } ?>

<tr>

<td colspan="5"><b>Tổng tiền</b></td>

<td class="total"><?php echo number_format($tong); ?> đ</td>

</tr>

</table>
</div>

<br>

<a href="taikhoan.php" class="btn">⬅ Quay lại</a>


<?php
if($donhang['trangthai']=="Chờ xác nhận"){
?>

<a href="?id=<?php echo $madh; ?>&huy=1"
class="btn-huy"
onclick="return confirm('Bạn chắc chắn muốn hủy đơn hàng?')">
Hủy đơn hàng
</a>

<?php } ?>

</div>

</div>