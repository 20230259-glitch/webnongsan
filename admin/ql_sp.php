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

$sp=mysqli_query($conn,"SELECT * FROM sanpham WHERE masp='$id'");
$data=mysqli_fetch_assoc($sp);
}

/* ===== THÊM ===== */

if(isset($_POST['them'])){

$tensp=$_POST['tensp'];
$gia=$_POST['gia'];
$soluong=$_POST['soluong'];
$donvi=$_POST['donvi'];
$madm=$_POST['madm'];
$mota=$_POST['mota'];

mysqli_query($conn,"
INSERT INTO sanpham(tensp,gia,soluong,mota,madm,donvi,ngaytao,luotmua)
VALUES('$tensp','$gia','$soluong','$mota','$madm','$donvi',NOW(),0)
");

$masp=mysqli_insert_id($conn);

/* upload ảnh */

$img=$_FILES['hinhanh']['name'];
$tmp=$_FILES['hinhanh']['tmp_name'];

move_uploaded_file($tmp,"../assets/images/".$img);

mysqli_query($conn,"
INSERT INTO hinhanh_sanpham(masp,duongdan)
VALUES('$masp','$img')
");

header("Location: ql_sp.php?msg=add");
exit();
}

/* ===== XÓA ===== */

if(isset($_GET['xoa'])){

$id=$_GET['xoa'];

/* kiểm tra số lượng */

$check=mysqli_query($conn,"SELECT soluong FROM sanpham WHERE masp='$id'");
$row=mysqli_fetch_assoc($check);

if($row['soluong']==0){

mysqli_query($conn,"DELETE FROM sanpham WHERE masp='$id'");

header("Location: ql_sp.php?msg=del");
exit();

}else{

header("Location: ql_sp.php?msg=notdel");
exit();

}

}

/* ===== SỬA ===== */

if(isset($_POST['sua'])){

$id=$_POST['masp'];
$tensp=$_POST['tensp'];
$gia=$_POST['gia'];
$soluong=$_POST['soluong'];
$donvi=$_POST['donvi'];
$madm=$_POST['madm'];
$mota=$_POST['mota'];

mysqli_query($conn,"
UPDATE sanpham SET
tensp='$tensp',
gia='$gia',
soluong='$soluong',
donvi='$donvi',
madm='$madm',
mota='$mota'
WHERE masp='$id'
");

header("Location: ql_sp.php?msg=edit");
exit();
}
include("../includes/header.php");

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Quản lý sản phẩm</title>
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
}

/* CONTAINER */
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
border:1px solid #ccc;
width:220px;
}

/* FORM */

.form-box{
background:white;
padding:25px;
border-radius:12px;
margin-bottom:30px;
box-shadow:0 5px 18px rgba(0,0,0,0.08);
}

label{
font-weight:600;
font-size:14px;
}

input,select,textarea{
width:100%;
padding:10px;
border-radius:8px;
border:1px solid #ccc;
margin-top:6px;
margin-bottom:15px;
}

textarea{
height:100px;
}

/* BUTTON */

button{
padding:10px 18px;
border:none;
border-radius:8px;
background:#16a34a;
color:white;
cursor:pointer;
}

button:hover{
background:#15803d;
}

/* TABLE */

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
}

th{
background:#065f46;
color:white;
padding:12px;
}

td{
padding:12px;
border-bottom:1px solid #eee;
text-align:center;
}

/* IMG */

td img{
width:60px;
height:60px;
object-fit:cover;
border-radius:6px;
}

/* BUTTON ACTION */

.btn{
padding:6px 12px;
border-radius:6px;
font-size:13px;
text-decoration:none;
color:white;
margin:2px;
}

.btn-edit{
background:#f59e0b;
}

.btn-del{
background:#ef4444;
}

.btn-view{
background:#3b82f6;
}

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

<h2> Quản lý sản phẩm</h2>

<div class="search-box">
<form method="GET">
<input type="text"
name="search"
value="<?php echo $search ?>"
placeholder="🔎 Tìm sản phẩm">
</form>
</div>

</div>

<?php
if(isset($_GET['msg'])){

if($_GET['msg']=="add"){
echo "<div class='success'>Thêm sản phẩm thành công</div>";
}

if($_GET['msg']=="edit"){
echo "<div class='success'>Cập nhật sản phẩm thành công</div>";
}

if($_GET['msg']=="del"){
echo "<div class='success'>Đã xóa sản phẩm</div>";
}

if($_GET['msg']=="notdel"){
echo "<div style='background:#ffdede;color:#c0392b;padding:12px;border-radius:8px;margin-bottom:15px'>
Không thể xóa vì sản phẩm vẫn còn hàng trong kho
</div>";
}

}
?>

<div class="form-box">

<form method="POST" enctype="multipart/form-data">

<input type="hidden"
name="masp"
value="<?php echo $edit?$data['masp']:'' ?>">

<label>Tên sản phẩm</label>
<input type="text" name="tensp"
value="<?php echo $edit?$data['tensp']:'' ?>" required>

<label>Giá</label>
<input type="number" name="gia"
value="<?php echo $edit?$data['gia']:'' ?>">

<label>Số lượng</label>
<input type="number" name="soluong"
value="<?php echo $edit?$data['soluong']:'' ?>">

<label>Đơn vị</label>
<input type="text" name="donvi"
value="<?php echo $edit?$data['donvi']:'' ?>">

<label>Danh mục</label>

<select name="madm">

<?php
$dm=mysqli_query($conn,"SELECT * FROM danhmuc");
while($d=mysqli_fetch_assoc($dm)){
?>

<option value="<?php echo $d['madm']; ?>">
<?php echo $d['tendm']; ?>
</option>

<?php } ?>

</select>

<label>Hình ảnh</label>
<input type="file" name="hinhanh">

<label>Mô tả</label>
<textarea name="mota"><?php echo $edit?$data['mota']:'' ?></textarea>

<?php if($edit){ ?>

<button name="sua">Cập nhật sản phẩm</button>

<?php }else{ ?>

<button name="them">Thêm sản phẩm</button>

<?php } ?>

</form>

</div>

<div class="table-box">

<table>

<tr>
<th>ID</th>
<th>Ảnh</th>
<th>Tên</th>
<th>Danh mục</th>
<th>Giá</th>
<th>Số lượng</th>
<th>Đơn vị</th>
<th>Lượt mua</th>
<th>Hành động</th>
</tr>

<?php

$sql="SELECT sanpham.*,danhmuc.tendm
FROM sanpham
LEFT JOIN danhmuc ON sanpham.madm=danhmuc.madm
WHERE sanpham.tensp LIKE '%$search%'";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){

$masp=$row['masp'];

$img=mysqli_query($conn,"
SELECT duongdan FROM hinhanh_sanpham
WHERE masp='$masp' LIMIT 1");

$h=mysqli_fetch_assoc($img);
?>

<tr>

<td><?php echo $row['masp']; ?></td>

<td>

<?php
$imgname = $h['duongdan'];

if(strpos($imgname,'.') === false){
    $imgname .= ".jpg";
}
?>

<img src="../assets/images/<?php echo $imgname; ?>">

</td>
<td><?php echo $row['tensp']; ?></td>

<td><?php echo $row['tendm']; ?></td>

<td><?php echo number_format($row['gia']); ?></td>

<td><?php echo $row['soluong']; ?></td>

<td><?php echo $row['donvi']; ?></td>

<td><?php echo $row['luotmua']; ?></td>

<td>

<a class="btn btn-view"
href="../chitietSP.php?id=<?php echo $row['masp']; ?>">
Xem
</a>

<a class="btn btn-edit"
href="?edit=<?php echo $row['masp']; ?>">
Sửa
</a>

<a class="btn btn-del"
href="?xoa=<?php echo $row['masp']; ?>"
onclick="return confirm('Xóa sản phẩm?')">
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