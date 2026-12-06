<?php
ob_start(); 
include("../config/database.php");


/* ===== EDIT ===== */

$edit=false;

if(isset($_GET['edit'])){

$id=$_GET['edit'];
$edit=true;

$img=mysqli_query($conn,"
SELECT * FROM hinhanh_sanpham
WHERE mahinh='$id'
");

$data=mysqli_fetch_assoc($img);

}

/* ===== THÊM HÌNH ===== */

if(isset($_POST['them'])){

$masp=$_POST['masp'];

$img=$_FILES['hinhanh']['name'];
$tmp=$_FILES['hinhanh']['tmp_name'];

move_uploaded_file($tmp,"../assets/images/".$img);

mysqli_query($conn,"
INSERT INTO hinhanh_sanpham(masp,duongdan)
VALUES('$masp','$img')
");

header("Location: ql_hinhanh.php?msg=add");
exit();

}

/* ===== UPDATE ===== */

if(isset($_POST['sua'])){

$id=$_POST['mahinh'];
$masp=$_POST['masp'];

$img=$_FILES['hinhanh']['name'];
$tmp=$_FILES['hinhanh']['tmp_name'];

if($img!=""){

move_uploaded_file($tmp,"../assets/IMAGES/".$img);

mysqli_query($conn,"
UPDATE hinhanh_sanpham
SET masp='$masp',
duongdan='$img'
WHERE mahinh='$id'
");

}else{

mysqli_query($conn,"
UPDATE hinhanh_sanpham
SET masp='$masp'
WHERE mahinh='$id'
");

}

header("Location: ql_hinhanh.php?msg=edit");
exit();

}

/* ===== XÓA ===== */

if(isset($_GET['xoa'])){

$id=$_GET['xoa'];

mysqli_query($conn,"
DELETE FROM hinhanh_sanpham
WHERE mahinh='$id'
");

header("Location: ql_hinhanh.php?msg=del");
exit();

}
include("../includes/header.php");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Quản lý hình ảnh</title>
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

/* SIDEBAR */

/* MAIN CONTAINER */

.container{
margin-left:260px;
padding:30px;
max-width:1200px;
}
/* TITLE BAR */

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

/* SEARCH */

.search-box{
display:flex;
gap:10px;
}

.search-box input{
padding:10px 14px;
border-radius:8px;
border:1px solid #d1d5db;
width:220px;
}

/* BUTTON ADD */

.btn-addtop{
background:#16a34a;
color:white;
padding:10px 16px;
border-radius:8px;
text-decoration:none;
font-size:14px;
font-weight:500;
}

.btn-addtop:hover{
background:#15803d;
}

/* FORM */

.form-box{
background:white;
padding:25px;
border-radius:12px;
margin-bottom:30px;
box-shadow:0 5px 18px rgba(0,0,0,0.08);
}

.form-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

label{
font-weight:600;
font-size:14px;
color:#374151;
}

input,select,textarea{
width:100%;
padding:10px;
border-radius:8px;
border:1px solid #d1d5db;
margin-top:5px;
font-size:14px;
}

textarea{
grid-column:1/3;
height:100px;
resize:none;
}

/* BUTTON */

button{
margin-top:10px;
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

/* TABLE */
table{
width:100%;
border-collapse:collapse;
background:white;
border-radius:12px;
overflow:hidden;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
table-layout:fixed;
}

/* ===== COLUMN WIDTH ===== */

th:nth-child(1),
td:nth-child(1){
width:80px;
text-align:center;
}

th:nth-child(2),
td:nth-child(2){
width:40%;
text-align:left;
padding-left:25px;
}

th:nth-child(3),
td:nth-child(3){
width:180px;
text-align:center;
}

th:nth-child(4),
td:nth-child(4){
width:180px;
text-align:center;
}

th{
background:#065f46;
color:white;
padding:12px;
font-size:14px;
}

td{
padding:12px;
border-bottom:1px solid #eee;
font-size:14px;
text-align:center;
word-break:break-word;

}

tr:hover{
background:#f8fafc;
}

/* IMAGE */

img{
width:80px;
height:80px;
object-fit:cover;
border-radius:8px;
}

/* ACTION BUTTON */

.btn{
padding:6px 12px;
border-radius:6px;
font-size:13px;
text-decoration:none;
color:white;
margin:2px;
display:inline-block;
}

.btn-view{
background:#3b82f6;
}

.btn-view:hover{
background:#2563eb;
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

/* SUCCESS MESSAGE */

.success{
background:#dcfce7;
color:#166534;
padding:10px;
border-radius:8px;
margin-bottom:15px;
font-size:14px;
}

/* ERROR MESSAGE */

.error{
background:#fee2e2;
color:#b91c1c;
padding:10px;
border-radius:8px;
margin-bottom:15px;
font-size:14px;
}

.table-box{
background:white;
border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
overflow-x:auto;
margin-top:20px;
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

<h2> Quản lý hình ảnh sản phẩm</h2>

<?php
if(isset($_GET['msg'])){

if($_GET['msg']=="add"){
echo "<div class='success'>Thêm hình ảnh thành công</div>";
}

if($_GET['msg']=="edit"){
echo "<div class='success'>Cập nhật hình ảnh thành công</div>";
}

if($_GET['msg']=="del"){
echo "<div class='success'>Đã xóa hình ảnh</div>";
}

}
?>

<div class="form-box">

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="mahinh"
value="<?php echo $edit?$data['mahinh']:'' ?>">

<label>Chọn sản phẩm</label>

<select name="masp">

<?php
$sp=mysqli_query($conn,"SELECT * FROM sanpham");

while($s=mysqli_fetch_assoc($sp)){
?>

<option value="<?php echo $s['masp']; ?>"
<?php if($edit && $data['masp']==$s['masp']) echo "selected"; ?>>

<?php echo $s['tensp']; ?>

</option>

<?php } ?>

</select>

<label>Chọn hình ảnh</label>

<input type="file" name="hinhanh">

<?php if($edit){ ?>

<button name="sua">Cập nhật ảnh</button>

<?php }else{ ?>

<button name="them">Upload hình</button>

<?php } ?>

</form>

</div>

<div class="table-box">
<table>
<tr>
<th>ID</th>
<th>Sản phẩm</th>
<th>Hình ảnh</th>
<th>Hành động</th>
</tr>

<?php

$sql="SELECT hinhanh_sanpham.*, sanpham.tensp
FROM hinhanh_sanpham
JOIN sanpham ON sanpham.masp = hinhanh_sanpham.masp
ORDER BY mahinh ASC";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['mahinh']; ?></td>

<td><?php echo $row['tensp']; ?></td>

<td>
<img src="../assets/images/<?php 
echo (strpos($row['duongdan'],'.')===false) 
? $row['duongdan'].'.jpg' 
: $row['duongdan']; 
?>">
</td>

<td>

<a class="btn btn-edit"
href="?edit=<?php echo $row['mahinh']; ?>">
Sửa
</a>

<a class="btn btn-del deleteBtn"
data-id="<?php echo $row['mahinh']; ?>">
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
<script>
document.querySelectorAll(".deleteBtn").forEach(btn=>{
btn.onclick=function(){

if(confirm("Xóa hình ảnh?")){

let id=this.dataset.id;

fetch("delete_img.php?id="+id)
.then(()=>{

this.closest("tr").remove();

});

}

}
});
</script>
<?php ob_end_flush(); ?>