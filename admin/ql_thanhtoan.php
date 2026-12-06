<?php
include("../config/database.php");


$search="";

if(isset($_GET['search'])){
$search=$_GET['search'];
}

/* ===== CẬP NHẬT TRẠNG THÁI ===== */

if(isset($_POST['capnhat'])){

$matt=$_POST['matt'];
$trangthai=$_POST['trangthai'];

mysqli_query($conn,"UPDATE thanhtoan 
SET trangthai='$trangthai'
WHERE matt='$matt'");

header("Location: ql_thanhtoan.php?msg=update");
exit();
}

/* ===== XÓA THANH TOÁN ===== */

if(isset($_GET['xoa'])){

$id=$_GET['xoa'];

mysqli_query($conn,"DELETE FROM thanhtoan WHERE matt='$id'");

header("Location: ql_thanhtoan.php?msg=del");
exit();
}

include("../includes/header.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Quản lý thanh toán</title>
<link rel="stylesheet" href="admin.css">

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
background:#f1f5f9;
}

/* ===== CONTAINER ===== */

.container{
margin-left:260px;
padding:30px;
max-width:1200px;
}

/* ===== TITLE BAR ===== */

.title-bar{
display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
gap:10px;
margin-bottom:25px;
}

.title-bar h2{
font-size:26px;
color:#1f2937;
}

/* ===== SEARCH ===== */

.search-box input{
padding:10px 14px;
border-radius:8px;
border:1px solid #ddd;
width:240px;
transition:0.2s;
}

.search-box input:focus{
border-color:#16a34a;
box-shadow:0 0 4px rgba(22,163,74,0.3);
}

/* ===== MESSAGE ===== */

.success{
background:#dcfce7;
color:#166534;
padding:12px;
border-radius:8px;
margin-bottom:20px;
}

/* ===== TABLE WRAPPER ===== */

.table-box{
background:white;
border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
overflow-x:auto;
}

/* ===== TABLE ===== */

table{
width:100%;
border-collapse:collapse;
min-width:900px;
}

th{
background:#065f46;
color:white;
padding:13px;
font-size:14px;
}

td{
padding:12px;
border-bottom:1px solid #eee;
text-align:center;
}

tr:hover{
background:#f8fafc;
}

/* ===== BUTTON ===== */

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

.btn-update{
background:#16a34a;
}

.btn-update:hover{
background:#15803d;
}

.btn-del{
background:#ef4444;
}

.btn-del:hover{
background:#dc2626;
}

/* SELECT */

select{
padding:6px 10px;
border-radius:6px;
border:1px solid #ddd;
}

/* ===== MOBILE ===== */

@media screen and (max-width:900px){

.container{
margin-left:220px;
padding:20px;
}

}

@media screen and (max-width:700px){

.container{
margin-left:0;
padding:15px;
}

.title-bar{
flex-direction:column;
align-items:flex-start;
}

.search-box input{
width:100%;
}

}
table{
width:100%;
border-collapse:collapse;
table-layout:fixed;
}

th, td{
text-align:center;
padding:12px;
}

th:nth-child(1){width:80px;}
th:nth-child(2){width:90px;}
th:nth-child(3){width:140px;}
th:nth-child(4){width:260px;}
th:nth-child(5){width:180px;}
th:nth-child(6){width:140px;}
th:nth-child(7){width:100px;}

.status-form{
display:flex;
align-items:center;
justify-content:center;
gap:8px;
}

.status-form select{
padding:6px 10px;
border-radius:6px;
border:1px solid #ccc;
}

.status-form button{
white-space:nowrap;
}
td{
border-bottom:1px solid #eee;
}

tr:hover{
background:#f9fafb;
}

.btn{
min-width:90px;
text-align:center;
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

<h2>💳 Quản lý thanh toán</h2>

<div class="search-box">

<form method="GET">
<input type="text" name="search"
value="<?php echo $search ?>"
placeholder="🔎 Tìm thanh toán">
</form>

</div>

</div>

<?php

if(isset($_GET['msg'])){

if($_GET['msg']=="update"){
echo "<div class='success'>Cập nhật trạng thái thanh toán thành công</div>";
}

if($_GET['msg']=="del"){
echo "<div class='success'>Đã xóa thanh toán</div>";
}

}

?>

<div class="table-box">
<table>
<tr>
<th>Mã TT</th>
<th>Mã đơn</th>
<th>Phương thức</th>
<th>Trạng thái thanh toán</th>
<th>Ngày thanh toán</th>
<th>Chi tiết</th>
<th>Hành động</th>
</tr>

<?php

$sql="SELECT *
FROM thanhtoan
WHERE matt LIKE '%$search%'
OR madh LIKE '%$search%'
ORDER BY matt DESC";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['matt']; ?></td>

<td><?php echo $row['madh']; ?></td>

<td><?php echo $row['phuongthuc']; ?></td>

<td>

<form method="POST" class="status-form">
<input type="hidden" name="matt"
value="<?php echo $row['matt']; ?>">

<select name="trangthai" style="margin-right:6px;">

<option value="Chưa thanh toán"
<?php if($row['trangthai']=="Chưa thanh toán") echo "selected"; ?>>
Chưa thanh toán
</option>

<option value="Chờ chuyển khoản"
<?php if($row['trangthai']=="Chờ chuyển khoản") echo "selected"; ?>>
Chờ chuyển khoản
</option>

<option value="Đã thanh toán"
<?php if($row['trangthai']=="Đã thanh toán") echo "selected"; ?>>
Đã thanh toán
</option>

</select>
<button class="btn btn-update" name="capnhat">
Cập nhật
</button>

</form>

</td>

<td><?php echo $row['ngaythanhtoan']; ?></td>

<td>

<a class="btn btn-update"
href="chitiet_donhang.php?id=<?php echo $row['madh']; ?>">
Xem hóa đơn
</a>

</td>

<td>

<a class="btn btn-del"
href="?xoa=<?php echo $row['matt']; ?>"
onclick="return confirm('Xóa thanh toán?')">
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