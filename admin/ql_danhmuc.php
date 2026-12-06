<?php
include("../config/database.php");

$search="";
if(isset($_GET['search'])){
$search=$_GET['search'];
}

/* ===== EDIT ===== */

$edit=false;

if(isset($_GET['edit'])){
$id=$_GET['edit'];
$edit=true;

$dm=mysqli_query($conn,"SELECT * FROM danhmuc WHERE madm='$id'");
$data=mysqli_fetch_assoc($dm);
}

/* ===== THÊM ===== */

if(isset($_POST['them'])){

$tendm=$_POST['tendm'];

mysqli_query($conn,"
INSERT INTO danhmuc(tendm)
VALUES('$tendm')
");

header("Location: ql_danhmuc.php?msg=add");
exit();
}

/* ===== XÓA ===== */

if(isset($_GET['xoa'])){

$id=$_GET['xoa'];

mysqli_query($conn,"
DELETE FROM danhmuc
WHERE madm='$id'
");

header("Location: ql_danhmuc.php?msg=del");
exit();
}

/* ===== SỬA ===== */

if(isset($_POST['sua'])){

$id=$_POST['madm'];
$tendm=$_POST['tendm'];

mysqli_query($conn,"
UPDATE danhmuc SET
tendm='$tendm'
WHERE madm='$id'
");

header("Location: ql_danhmuc.php?msg=edit");
exit();
}
include("../includes/header.php");

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Quản lý danh mục</title>
<link rel="stylesheet" href="admin.css">

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
background:#eef2f7;
overflow-x:hidden;
}

/* ===== SIDEBAR ===== */

.menu{
width:260px;
height:100vh;
position:fixed;
left:0;
top:0;
background:linear-gradient(180deg,#064e3b,#065f46,#16a34a);
padding-top:30px;
box-shadow:3px 0 15px rgba(0,0,0,0.15);
z-index:1000;
}

.menu h3{
color:white;
margin-left:25px;
margin-bottom:35px;
font-size:24px;
}

.menu a{
display:block;
padding:14px 25px;
color:#d1fae5;
text-decoration:none;
font-size:16px;
border-radius:8px;
margin:6px 12px;
transition:0.25s;
}

.menu a:hover{
background:#22c55e;
padding-left:32px;
}

/* ===== CONTAINER ===== */

.container{
margin-left:260px;
padding:25px;
width:calc(100% - 260px);
max-width:100%;
}
/* ===== TITLE ===== */

.title-bar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
}

.title-bar h2{
font-size:28px;
color:#1f2937;
}

/* ===== SEARCH ===== */

.search-box input{
padding:10px 14px;
border-radius:8px;
border:1px solid #d1d5db;
width:230px;
}

/* ===== FORM ===== */

.form-box{
background:white;
padding:25px;
border-radius:12px;
margin-bottom:30px;
box-shadow:0 5px 18px rgba(0,0,0,0.08);
}
.form-box input{
max-width:400px;
}
label{
font-weight:600;
font-size:14px;
color:#374151;
}

input{
width:100%;
padding:10px;
border-radius:8px;
border:1px solid #d1d5db;
margin-top:6px;
margin-bottom:15px;
}

/* ===== BUTTON ===== */

button{
padding:10px 18px;
border:none;
border-radius:8px;
background:#16a34a;
color:white;
font-size:14px;
cursor:pointer;
}

button:hover{
background:#15803d;
}

/* ===== TABLE ===== */
.table-box{
width:100%;
overflow-x:auto;
}
table{
width:100%;
border-collapse:collapse;
background:white;
border-radius:12px;
overflow:hidden;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
min-width:600px;
table-layout:fixed;
}

/* HEADER */

th{
background:#065f46;
color:white;
padding:12px;
font-size:14px;
}

/* CELL */

td{
padding:14px;
border-bottom:1px solid #eee;
font-size:14px;
text-align:center;
vertical-align:middle;
}

/* ROW HOVER */

tr:hover{
background:#f8fafc;
}

/* COLUMN WIDTH */
th:nth-child(1),
td:nth-child(1){
width:80px;
text-align:center;
}

th:nth-child(2),
td:nth-child(2){
width:auto;
text-align:left;
padding-left:20px;
}

th:nth-child(3),
td:nth-child(3){
width:200px;
text-align:center;
}
td:last-child{
display:flex;
justify-content:center;
gap:8px;
}
/* ===== ACTION BUTTON ===== */

.btn{
padding:6px 12px;
border-radius:6px;
font-size:13px;
text-decoration:none;
color:white;
margin:2px;
display:inline-block;
}

.btn-edit{
background:#f59e0b;
}

.btn-edit:hover{
background:#d97706;
}

.btn-del{
background:#ef4444;
}

.btn-del:hover{
background:#dc2626;
}

/* ===== MESSAGE ===== */

.success{
background:#dcfce7;
color:#166534;
padding:10px;
border-radius:8px;
margin-bottom:15px;
}

/* ===== RESPONSIVE ===== */

@media screen and (max-width:1000px){

.container{
margin-left:260px;
width:calc(100% - 260px);
}

}

/* MOBILE */

@media screen and (max-width:700px){

.menu{
width:220px;
}

.container{
margin-left:220px;
min-width:800px;
}

.search-box input{
width:180px;
}

}
</style>

</head>

<body>

<div class="menu">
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
</div>

<div class="container">

<div class="title-bar">

<h2> Quản lý danh mục</h2>

<div class="search-box">
<form method="GET">
<input type="text"
name="search"
value="<?php echo $search ?>"
placeholder="🔎 Tìm danh mục...">
</form>
</div>

</div>

<?php

if(isset($_GET['msg'])){

if($_GET['msg']=="add"){
echo "<div class='success'>Thêm danh mục thành công</div>";
}

if($_GET['msg']=="edit"){
echo "<div class='success'>Cập nhật danh mục thành công</div>";
}

if($_GET['msg']=="del"){
echo "<div class='success'>Đã xóa danh mục</div>";
}

}

?>

<div class="form-box">

<form method="POST">

<input type="hidden"
name="madm"
value="<?php echo $edit?$data['madm']:'' ?>">

<label>Tên danh mục</label>

<input type="text"
name="tendm"
value="<?php echo $edit?$data['tendm']:'' ?>"
required>

<?php if($edit){ ?>

<button name="sua">Cập nhật</button>

<?php }else{ ?>

<button name="them">Thêm danh mục</button>

<?php } ?>

</form>

</div>

<div class="table-box">
<table>
<tr>
<th>ID</th>
<th>Tên danh mục</th>
<th>Hành động</th>
</tr>

<?php

$sql="SELECT * FROM danhmuc
WHERE tendm LIKE '%$search%'
ORDER BY madm ASC";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['madm']; ?></td>

<td><?php echo $row['tendm']; ?></td>

<td>

<a class="btn btn-edit"
href="?edit=<?php echo $row['madm']; ?>">
Sửa
</a>

<a class="btn btn-del"
href="?xoa=<?php echo $row['madm']; ?>"
onclick="return confirm('Xóa danh mục?')">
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