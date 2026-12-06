<?php
include("../config/database.php");

/* ================= XÓA KHÁCH HÀNG ================= */
if(isset($_GET['xoa'])){

$id = (int)$_GET['xoa'];

mysqli_query($conn,"DELETE FROM nguoidung WHERE makh=$id");

header("Location: ql_khachhang.php?msg=del");
exit();

}

/* ================= TOP 5 KHÁCH MUA NHIỀU ================= */

$top_sql="
SELECT nguoidung.hoten, COUNT(donhang.madh) AS luotmua
FROM nguoidung
LEFT JOIN donhang ON nguoidung.makh = donhang.makh
GROUP BY nguoidung.makh
ORDER BY luotmua DESC
LIMIT 5
";

$top=mysqli_query($conn,$top_sql);

if(!$top){
die(mysqli_error($conn));
}

/* ================= DANH SÁCH KHÁCH HÀNG ================= */

if(isset($_GET['tukhoa']) && $_GET['tukhoa']!=""){

$tk=$_GET['tukhoa'];

$sql="
SELECT nguoidung.*, COUNT(donhang.madh) AS luotmua
FROM nguoidung
LEFT JOIN donhang ON nguoidung.makh = donhang.makh
WHERE nguoidung.hoten LIKE '%$tk%'
OR nguoidung.email LIKE '%$tk%'
OR nguoidung.sdt LIKE '%$tk%'
GROUP BY nguoidung.makh
ORDER BY nguoidung.makh ASC
";

}else{

$sql="
SELECT nguoidung.*, COUNT(donhang.madh) AS luotmua
FROM nguoidung
LEFT JOIN donhang ON nguoidung.makh = donhang.makh
GROUP BY nguoidung.makh
ORDER BY nguoidung.makh ASC
";

}

$result=mysqli_query($conn,$sql);

if(!$result){
die(mysqli_error($conn));
}
include("../includes/header.php");

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Quản lý khách hàng</title>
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

/* ===== HEADER ===== */

.header{
display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
gap:10px;
margin-bottom:25px;
}

.header h2{
color:#1f2937;
font-size:24px;
}

/* ===== SEARCH ===== */

.search{
display:flex;
gap:10px;
flex-wrap:wrap;
}

.search input{
padding:10px 14px;
width:220px;
border-radius:8px;
border:1px solid #ddd;
outline:none;
transition:0.2s;
}

.search input:focus{
border-color:#16a34a;
box-shadow:0 0 4px rgba(22,163,74,0.3);
}

.search button{
padding:10px 16px;
background:#16a34a;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
}

.search button:hover{
background:#15803d;
}

/* RESET */

.reset{
padding:10px 16px;
background:#e5e7eb;
border-radius:8px;
text-decoration:none;
color:#111;
font-size:14px;
}

/* ===== SUCCESS ===== */

.success{
background:#dcfce7;
color:#166534;
padding:12px;
border-radius:8px;
margin-bottom:20px;
}

/* ===== TOP KHÁCH ===== */

.topkhach{
display:flex;
gap:20px;
flex-wrap:wrap;
margin-bottom:30px;
}

.card{
background:linear-gradient(to bottom,#22c55e,#dcfce7);
padding:20px;
border-radius:12px;
box-shadow:0 6px 15px rgba(0,0,0,0.15);
width:180px;
text-align:center;
transition:0.3s;
}

.card:hover{
transform:translateY(-6px);
box-shadow:0 12px 25px rgba(0,0,0,0.25);
}

.card h3{
color:#064e3b;
margin-bottom:10px;
font-size:16px;
}

.card p{
font-size:22px;
color:#065f46;
font-weight:bold;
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
table-layout:fixed;
min-width:1000px;
}

/* ===== COLUMN WIDTH ===== */

th:nth-child(1), td:nth-child(1){
width:60px;
}

th:nth-child(2), td:nth-child(2){
width:180px;
text-align:left;
}
th:nth-child(3), td:nth-child(3){
width:220px;
text-align:left;
}

th:nth-child(4), td:nth-child(4){
width:120px;
}

th:nth-child(5), td:nth-child(5){
width:180px;
text-align:left;
}

th:nth-child(6), td:nth-child(6){
width:90px;
}

th:nth-child(7), td:nth-child(7){
width:160px;
}

th:nth-child(8), td:nth-child(8){
width:140px;
}
td:last-child{
text-align:center;
white-space:nowrap;
}

th{
background:#065f46;
color:white;
padding:14px;
font-weight:500;
font-size:14px;
}

td{
padding:14px 10px;
border-bottom:1px solid #eee;
text-align:center;
font-size:14px;
vertical-align:middle;
word-break:break-word;
}
td{
overflow:hidden;
text-overflow:ellipsis;
}

tr:hover{
background:#f8fafc;
}

/* ===== BUTTON ===== */

.btn{
padding:6px 12px;
border-radius:6px;
text-decoration:none;
color:white;
font-size:13px;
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

.header{
flex-direction:column;
align-items:flex-start;
}

.search input{
width:100%;
}

.topkhach{
justify-content:center;
}

.card{
width:140px;
}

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

<div class="header">



<form method="GET" class="search">

<input type="text" name="tukhoa"
placeholder="🔍 Tìm khách hàng..."
value="<?php if(isset($_GET['tukhoa'])) echo $_GET['tukhoa']; ?>">

<button type="submit">Tìm</button>

<a href="ql_khachhang.php" class="reset">Reset</a>

</form>

</div>
<h3 style="margin-bottom:15px;"> Top 5 khách mua nhiều</h3>

<div class="topkhach">

<?php while($t=mysqli_fetch_assoc($top)){ ?>

<div class="card">

<h3><?php echo $t['hoten']; ?></h3>

<p><?php echo $t['luotmua']; ?> đơn</p>

</div>

<?php } ?>

</div>
<?php
if(isset($_GET['msg'])){
if($_GET['msg']=="del"){
echo "<div class='success'>Đã xóa khách hàng</div>";
}
}
?>

<div class="table-box">
<table>
<tr>
<th>ID</th>
<th>Họ tên</th>
<th>Email</th>
<th>SĐT</th>
<th>Địa chỉ</th>
<th>Lượt mua</th>
<th>Ngày tạo</th>
<th>Hành động</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['makh']; ?></td>
<td><?php echo $row['hoten']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['sdt']; ?></td>
<td><?php echo $row['diachi']; ?></td>
<td style="color:green;font-weight:bold;"><?php echo $row['luotmua']; ?></td>
<td><?php echo $row['ngaytao']; ?></td>

<td>

<a class="btn btn-edit"
href="edit_khachhang.php?id=<?php echo $row['makh']; ?>">
Sửa
</a>

<a class="btn btn-del"
href="?xoa=<?php echo $row['makh']; ?>"
onclick="return confirm('Xóa khách hàng này?')">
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