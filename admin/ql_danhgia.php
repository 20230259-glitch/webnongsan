<?php
include("../config/database.php");

$search="";

if(isset($_GET['search'])){
$search=$_GET['search'];
}

/* ===== XÓA ===== */

if(isset($_GET['xoa'])){

$id=$_GET['xoa'];

mysqli_query($conn,"DELETE FROM danhgia WHERE madg='$id'");

header("Location: ql_danhgia.php?msg=del");
exit();
}
include("../includes/header.php");

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Quản lý đánh giá</title>
<link rel="stylesheet" href="admin.css">

<style>

body{
font-family:Arial;
background:#eef2f7;
margin:0;
}

/* CONTAINER */
.container{
margin-left:260px;
padding:30px;
max-width:1200px;
margin-top:5px;
}

h2{
margin-bottom:20px;
}

/* SEARCH BOX */
/* TITLE BAR */

.title-bar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

/* SEARCH */

.search-box{
display:flex;
gap:10px;
align-items:center;
}

.search-box input{
padding:10px 14px;
border-radius:8px;
border:1px solid #ddd;
width:250px;
}

.btn-search{
background:#16a34a;
color:white;
border:none;
padding:10px 16px;
border-radius:8px;
cursor:pointer;
}

.btn-search:hover{
background:#15803d;
}

.btn-reset{
background:#ef4444;
color:white;
padding:10px 16px;
border-radius:8px;
text-decoration:none;
}

.btn-reset:hover{
background:#dc2626;
}

/* TABLE */
.table-box{
background:white;
border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
overflow-x:auto;
margin-top:10px;
}

table{
width:100%;
border-collapse:collapse;
table-layout:fixed;
min-width:900px;
}

/* COLUMN WIDTH */

th:nth-child(1), td:nth-child(1){
width:60px;
text-align:center;
}

th:nth-child(2), td:nth-child(2){
width:180px;
}

th:nth-child(3), td:nth-child(3){
width:160px;
}

th:nth-child(4), td:nth-child(4){
width:120px;
text-align:center;
}

th:nth-child(5), td:nth-child(5){
width:300px;
}

th:nth-child(6), td:nth-child(6){
width:160px;
}

th:nth-child(7), td:nth-child(7){
width:100px;
text-align:center;
}

th{
background:#065f46;
color:white;
padding:12px;
text-align:left;
}
td{
padding:14px 10px;
border-bottom:1px solid #eee;
word-break:break-word;
vertical-align:middle;
}
td:last-child{
white-space:nowrap;
}
tr:hover{
background:#f1f5f9;
transition:0.2s;
}

/* STAR */

.star{
color:#facc15;
font-size:16px;
}

/* DELETE BUTTON */

.btn{
padding:6px 12px;
background:#ef4444;
color:white;
border-radius:6px;
text-decoration:none;
}

.btn:hover{
background:#dc2626;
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

<h2> Quản lý đánh giá</h2>

<form method="GET" class="search-box">

<input type="text" name="search"
placeholder="🔎 Tìm đánh giá..."
value="<?php echo $search ?>">

<button type="submit" class="btn-search">Tìm</button>

<a href="ql_danhgia.php" class="btn-reset">Reset</a>

</form>

</div>

<div class="table-box">
<table>
<tr>
<th>Mã</th>
<th>Sản phẩm</th>
<th>Khách</th>
<th>Sao</th>
<th>Bình luận</th>
<th>Ngày</th>
<th>Xóa</th>
</tr>

<?php

$sql="SELECT dg.*, sp.tensp, nd.hoten
FROM danhgia dg
JOIN sanpham sp ON dg.masp=sp.masp
JOIN nguoidung nd ON dg.makh=nd.makh
WHERE dg.binhluan LIKE '%$search%'
ORDER BY dg.madg DESC";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['madg']; ?></td>

<td><?php echo $row['tensp']; ?></td>

<td><?php echo $row['hoten']; ?></td>

<td>

<?php

for($i=1;$i<=$row['sosao'];$i++){
echo "<span class='star'>★</span>";
}

?>

</td>

<td><?php echo $row['binhluan']; ?></td>

<td><?php echo $row['ngay']; ?></td>

<td>

<a class="btn"
href="?xoa=<?php echo $row['madg']; ?>"
onclick="return confirm('Xóa đánh giá?')">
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