<?php
include("../config/database.php");

$search="";

/* ===== CẬP NHẬT TRẠNG THÁI ===== */

if(isset($_POST['capnhat'])){

$madh=$_POST['madh'];
$trangthai=$_POST['trangthai'];

mysqli_query($conn,"UPDATE donhang 
SET trangthai='$trangthai'
WHERE madh='$madh'");

header("Location: ql_donhang.php?msg=update");
exit();
}

/* ===== XÓA ĐƠN ===== */

if(isset($_GET['xoa'])){

$id=$_GET['xoa'];

mysqli_query($conn,"DELETE FROM donhang WHERE madh='$id'");

header("Location: ql_donhang.php?msg=del");
exit();
}

if(isset($_GET['search'])){
$search=$_GET['search'];
}

include("../includes/header.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Quản lý đơn hàng</title>
<link rel="stylesheet" href="admin.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Inter','Segoe UI',sans-serif;
}

body{
background:#eef2f7;
}
/* ===== CONTAINER ===== */
.container{
margin-left:260px;
padding:30px;
max-width:1200px;
}

/* TITLE */

.title-bar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
}

.title-bar h2{
font-size:28px;
}

/* SEARCH */

.search-box input{
padding:10px 14px;
border-radius:8px;
border:1px solid #d1d5db;
width:250px;
}

/* TABLE */
.table-box{
background:white;
border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
overflow-x:auto;
margin-top:20px;
}

table{
width:100%;
border-collapse:collapse;
table-layout:fixed;
min-width:950px;
overflow:hidden;
}
/* COLUMN WIDTH */

th:nth-child(1), td:nth-child(1){
width:80px;
text-align:center;
}

th:nth-child(2), td:nth-child(2){
width:180px;
text-align:left;
}

th:nth-child(3), td:nth-child(3){
width:130px;
text-align:center;
}

th:nth-child(4), td:nth-child(4){
width:220px;
text-align:left;
}

th:nth-child(5), td:nth-child(5){
width:160px;
}

th:nth-child(6), td:nth-child(6){
width:200px;
}

th:nth-child(7), td:nth-child(7){
width:150px;
}

td form{
display:flex;
gap:6px;
justify-content:center;
align-items:center;
flex-wrap:nowrap;
}

select{
padding:6px 8px;
border-radius:6px;
border:1px solid #ddd;
font-size:13px;
}

th{
background:#065f46;
color:white;
padding:12px;
}
td{
padding:14px 10px;
border-bottom:1px solid #eee;
font-size:14px;
vertical-align:middle;
word-break:break-word;
}
tr:hover{
background:#f1f5f9;
transition:0.2s;
}
td:last-child{
white-space:nowrap;
text-align:center;
}
/* BUTTON */

.btn{
padding:6px 12px;
border-radius:6px;
font-size:13px;
text-decoration:none;
color:white;
margin:2px;
display:inline-block;
border:none;
cursor:pointer;
}

.btn-view{background:#3b82f6;}
.btn-update{
background:#16a34a;
white-space:nowrap;
padding:6px 14px;
min-width:90px;
}.btn-del{background:#ef4444;}

.btn-view:hover{background:#2563eb;}
.btn-update:hover{background:#15803d;}
.btn-del:hover{background:#dc2626;}

/* MESSAGE */

.success{
background:#dcfce7;
color:#166534;
padding:10px;
border-radius:8px;
margin-bottom:15px;
}

</style>
</head>

<body>

<div class="sidebar">

<h3> FreshFarm Admin</h3>

<a href="../quanly.php"> Dashboard</a>
<a href="ql_sp.php"> Quản Lý Sản Phẩm</a>
<a href="ql_danhmuc.php"> Quản Lý Danh Mục</a>
<a href="ql_hinhanh.php"> Quản Lý Hình Ảnh</a>
<a href="ql_khachhang.php"> Quản Lý Khách Hàng</a>
<a href="ql_donhang.php"> Quản Lý Đơn Hàng</a>
<a href="ql_thanhtoan.php"> Thanh Toán</a>
<a href="ql_danhgia.php"> Đánh Giá</a>

</div>

<div class="container">

<div class="title-bar">

<h2> Quản lý đơn hàng</h2>

<div class="search-box">

<form method="GET">
<input type="text" name="search"
value="<?php echo $search ?>"
placeholder="🔎 Tìm đơn hàng">
</form>

</div>

</div>

<?php

if(isset($_GET['msg'])){

if($_GET['msg']=="update"){
echo "<div class='success'>Cập nhật trạng thái thành công</div>";
}

if($_GET['msg']=="del"){
echo "<div class='success'>Đã xóa đơn hàng</div>";
}

}

?>

<div class="table-box">
<table>
<tr>
<th>Mã ĐH</th>
<th>Khách hàng</th>
<th>Tổng tiền</th>
<th>Địa chỉ giao</th>
<th>Ngày đặt</th>
<th>Trạng thái</th>
<th>Hành động</th>
</tr>

<?php

$sql="SELECT donhang.*,nguoidung.hoten
FROM donhang
LEFT JOIN nguoidung ON donhang.makh=nguoidung.makh
WHERE donhang.madh LIKE '%$search%'
OR nguoidung.hoten LIKE '%$search%'
ORDER BY madh DESC";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['madh']; ?></td>

<td><?php echo $row['hoten']; ?></td>

<td><?php echo number_format($row['tongtien']); ?> đ</td>

<td><?php echo $row['diachi_giao']; ?></td>

<td><?php echo $row['ngaydat']; ?></td>

<td>

<form method="POST">

<input type="hidden" name="madh"
value="<?php echo $row['madh']; ?>">

<select name="trangthai">

<option <?php if($row['trangthai']=="Chờ xác nhận") echo "selected"; ?>>
Chờ xác nhận
</option>

<option <?php if($row['trangthai']=="Đang giao") echo "selected"; ?>>
Đang giao
</option>

<option <?php if($row['trangthai']=="Hoàn thành") echo "selected"; ?>>
Hoàn thành
</option>

<option <?php if($row['trangthai']=="Đã hủy") echo "selected"; ?>>
Đã hủy
</option>

</select>

<button class="btn btn-update" name="capnhat">
Cập nhật
</button>

</form>

</td>

<td>

<a class="btn btn-view"
href="chitiet_donhang.php?id=<?php echo $row['madh']; ?>">
Xem
</a>

<a class="btn btn-del"
href="?xoa=<?php echo $row['madh']; ?>"
onclick="return confirm('Xóa đơn hàng?')">
Xóa
</a>

</td>

</tr>

<?php } ?>

</table>
</div>

</div>

</body>
</html>