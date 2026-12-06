<?php
session_start();
include("config/database.php");
include("includes/header.php");

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
echo "<h3 style='color:red;text-align:center;margin-top:50px'>Bạn không có quyền truy cập</h3>";
exit();
}

/* ADMIN INFO */

$admin_name = "Admin";
$email = "";

if(isset($_SESSION['user_name'])){
    $admin_name = $_SESSION['user_name'];
}

if(isset($_SESSION['user_email'])){
    $email = $_SESSION['user_email'];
}

/* TÌM KIẾM */

$keyword="";
if(isset($_GET['search'])){
$keyword=$_GET['search'];
}

$search_sp=mysqli_query($conn,"
SELECT * FROM sanpham
WHERE tensp LIKE '%$keyword%'
LIMIT 10
");
/* ================= THỐNG KÊ ================= */

$total_sp = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as t FROM sanpham"))['t'];

$total_dm = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as t FROM danhmuc"))['t'];

$total_kh = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as t FROM nguoidung WHERE role='user'"))['t'];

$total_dh = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as t FROM donhang"))['t'];

/* ===== DOANH THU CHỈ TÍNH ĐƠN HOÀN THÀNH ===== */

$total_dt = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT SUM(tongtien) as t 
FROM donhang
WHERE trangthai='Hoàn thành'
"))['t'];

/* ===== DOANH THU HÔM NAY ===== */

$today = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(tongtien),0) as t
FROM donhang
WHERE DATE(ngaydat)=CURDATE()
AND trangthai='Hoàn thành'
"))['t'];

/* ===== THỐNG KÊ TRẠNG THÁI ĐƠN ===== */

$cho = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as t FROM donhang WHERE trangthai='Chờ xác nhận'"))['t'];

$giao = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as t FROM donhang WHERE trangthai='Đang giao'"))['t'];

$done = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as t FROM donhang WHERE trangthai='Hoàn thành'"))['t'];

$huy = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as t FROM donhang WHERE trangthai='Đã hủy'"))['t'];

/* TOP SẢN PHẨM */

$top_sp = mysqli_query($conn,"
SELECT sanpham.tensp, SUM(chitiet_donhang.soluong) as sl
FROM chitiet_donhang
JOIN sanpham ON sanpham.masp=chitiet_donhang.masp
GROUP BY sanpham.masp
ORDER BY sl DESC
LIMIT 5
");

/* ĐƠN HÀNG GẦN ĐÂY */

$order_recent = mysqli_query($conn,"
SELECT 
donhang.madh,
nguoidung.makh,
hoten,
email,
sdt,
diachi,
ngaydat,

GROUP_CONCAT(sanpham.tensp SEPARATOR '<br>') tensp,
GROUP_CONCAT(chitiet_donhang.soluong SEPARATOR '<br>') soluong,
GROUP_CONCAT(sanpham.donvi SEPARATOR '<br>') donvi,

SUM(chitiet_donhang.soluong * chitiet_donhang.dongia) tongtien

FROM donhang

JOIN nguoidung 
ON nguoidung.makh = donhang.makh

JOIN chitiet_donhang 
ON chitiet_donhang.madh = donhang.madh

JOIN sanpham 
ON sanpham.masp = chitiet_donhang.masp

GROUP BY donhang.madh

ORDER BY ngaydat DESC
LIMIT 6
");

/* CHART DOANH THU */

$chart = mysqli_query($conn,"
SELECT MONTH(ngaydat) thang, SUM(tongtien) tong
FROM donhang
WHERE trangthai='Hoàn thành'
GROUP BY MONTH(ngaydat)
ORDER BY thang
");

$thang=[];
$tien=[];

while($r=mysqli_fetch_assoc($chart)){
$thang[]=$r['thang'];
$tien[]=$r['tong'];
}

/* PIE DANH MỤC */

$pie=mysqli_query($conn,"
SELECT tendm, COUNT(sanpham.masp) sl
FROM danhmuc
LEFT JOIN sanpham ON sanpham.madm=danhmuc.madm
GROUP BY danhmuc.madm
");

$dm=[];
$sl=[];

while($r=mysqli_fetch_assoc($pie)){
$dm[]=$r['tendm'];
$sl[]=$r['sl'];
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>FreshFarm Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&family=Inter:wght@400;500&display=swap" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Inter',sans-serif;
}

body{
background:#f1f5f9;
}

/* SIDEBAR */

.sidebar{
width:260px;
height:100vh;
position:fixed;
left:0;
top:60px;
background:linear-gradient(180deg,#064e3b,#065f46,#16a34a);
padding-top:30px;
box-shadow:4px 0 20px rgba(0,0,0,0.1);
}

.sidebar h3{
color:white;
margin-left:25px;
margin-bottom:40px;
font-size:24px;
}

.sidebar a{
display:block;
padding:14px 25px;
color:#d1fae5;
text-decoration:none;
font-size:16px;
margin:5px 10px;
border-radius:8px;
transition:0.25s;
}

.sidebar a:hover{
background:#22c55e;
padding-left:30px;
}

/* MAIN */

.main{
margin-left:260px;
margin-top:10px;
padding:30px;
}

/* TOPBAR */

.topbar{
background:white;
padding:25px 30px;
border-radius:12px;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 5px 15px rgba(0,0,0,0.08);
min-height:px;
}

.search input{
padding:10px 15px;
border-radius:8px;
border:1px solid #ddd;
width:260px;
}

/* ADMIN */

.admin-box{
display:flex;
align-items:center;
gap:10px;
}

.admin-avatar{
width:40px;
height:40px;
border-radius:50%;
background:#16a34a;
display:flex;
align-items:center;
justify-content:center;
color:white;
font-size:18px;
}

.admin-name{
font-weight:600;
}

.admin-email{
font-size:12px;
color:#64748b;
}

/* CARDS */

.cards{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:20px;
margin-top:25px;
}

.card{
background:white;
padding:20px;
border-radius:12px;
box-shadow:0 6px 15px rgba(0,0,0,0.08);
transition:0.25s;
}

.card:hover{
transform:translateY(-5px);
}

.card h3{
color:#64748b;
font-size:14px;
}

.card h2{
margin-top:5px;
font-size:26px;
color:#111827;
}

/* GRID */

.grid{
display:grid;
grid-template-columns:2fr 1fr;
gap:20px;
margin-top:25px;
}

.box{
background:white;
padding:20px;
border-radius:12px;
box-shadow:0 6px 15px rgba(0,0,0,0.08);
}

.box h3{
margin-bottom:10px;
}

/* TABLE */

table{
width:100%;
border-collapse:collapse;
margin-top:10px;
}

th{
background:#065f46;
color:white;
padding:10px;
font-size:14px;
}

td{
padding:10px;
border-bottom:1px solid #eee;
font-size:14px;
}

tr:hover{
background:#f9fafb;
}

/* LOWER */

.grid3{
display:grid;
grid-template-columns:1fr 1fr 1fr;
gap:20px;
margin-top:20px;
}

.box p{
margin:6px 0;
}
/* ================= MOBILE ================= */

@media (max-width:1024px){

/* CARDS */
.cards{
grid-template-columns:repeat(2,1fr);
}

/* GRID */
.grid{
grid-template-columns:1fr;
}

.grid3{
grid-template-columns:1fr;
}

}

/* MOBILE NHỎ */

@media (max-width:768px){

/* SIDEBAR */
.sidebar{
position:relative;
width:100%;
height:auto;
top:0;
display:flex;
flex-wrap:wrap;
padding:10px;
justify-content:center;
}

.sidebar h3{
width:100%;
text-align:center;
margin-bottom:10px;
}

.sidebar a{
padding:8px 12px;
margin:4px;
font-size:14px;
}

/* MAIN */
.main{
margin-left:0;
padding:15px;
}

/* TOPBAR */
.topbar{
flex-direction:column;
gap:10px;
align-items:flex-start;
}

/* CARDS */
.cards{
grid-template-columns:1fr 1fr;
gap:12px;
}

/* CARD TEXT */
.card h2{
font-size:20px;
}

/* TABLE SCROLL */
.box{
overflow-x:auto;
}

table{
min-width:800px;
}

}

/* MOBILE RẤT NHỎ */

@media (max-width:480px){

.cards{
grid-template-columns:1fr;
}

.card{
padding:15px;
}

.card h2{
font-size:18px;
}

.search input{
width:100%;
}

}
</style>

</head>

<body>
<div class="sidebar">

<h3 > FreshFarm Admin</h3>

<a href="quanly.php"> Dashboard</a>
<a href="admin/ql_sp.php"> Quản Lý Sản Phẩm</a>
<a href="admin/ql_danhmuc.php"> Quản Lý Danh Mục</a>
<a href="admin/ql_hinhanh.php">Quản Lý Hình Ảnh</a>
<a href="admin/ql_khachhang.php"> Quản Lý Khách Hàng</a>
<a href="admin/ql_donhang.php"> Quản Lý Đơn Hàng</a>
<a href="admin/ql_thanhtoan.php"> Thanh Toán</a>
<a href="admin/ql_danhgia.php"> Đánh Giá</a>
</div>


</div>

<div class="main">



<div class="cards">

<div class="card"><h3>Tổng Sản Phẩm</h3><h2><?php echo $total_sp ?></h2></div>
<div class="card"><h3>Tổng Danh Mục</h3><h2><?php echo $total_dm ?></h2></div>
<div class="card"><h3>Tổng Khách Hàng</h3><h2><?php echo $total_kh ?></h2></div>
<div class="card"><h3>Tổng Đơn Hàng</h3><h2><?php echo $total_dh ?></h2></div>
<div class="card">
<h3>Đơn Chờ Xác Nhận</h3>
<h2 style="color:#f59e0b"><?php echo $cho ?></h2>
</div>

<div class="card">
<h3>Đang Giao</h3>
<h2 style="color:#3b82f6"><?php echo $giao ?></h2>
</div>

<div class="card">
<h3>Hoàn Thành</h3>
<h2 style="color:#16a34a"><?php echo $done ?></h2>
</div>

<div class="card">
<h3>Đã Hủy</h3>
<h2 style="color:#ef4444"><?php echo $huy ?></h2>
</div>
<div class="card"><h3>Tổng Doanh Thu</h3><h2><?php echo number_format($total_dt) ?>đ</h2></div>
</div>

<div class="grid">

<div class="box">

<h3>Doanh Thu Theo Tháng</h3>
<canvas id="chart"></canvas>

</div>

<div class="box">

<h3>Tỷ Lệ Sản Phẩm</h3>
<canvas id="pie"></canvas>

</div>

</div>

<div class="grid3">

<div class="box">

<h3>Top Sản Phẩm Bán Chạy</h3>

<?php while($r=mysqli_fetch_assoc($top_sp)){ ?>
<p>🔥 <?php echo $r['tensp'] ?></strong>  – Đã bán <?php echo $r['sl'] ?> sản phẩm</p>
<?php } ?>

</div>

<div class="box">
<h3>Doanh Thu Hôm Nay</h3>
<h2 style="color:#16a34a"><?php echo number_format($today) ?>đ</h2>
</div>

<div class="box">
<h3>Phương Thức Thanh Toán</h3>
<p> COD</p>
<p> Banking</p>
</div>

</div>

<div class="box" style="margin-top:20px">

<h3>Đơn Hàng Gần Đây</h3>

<table>

<tr>
<th>Mã ĐH</th>
<th>Khách</th>
<th>Email</th>
<th>SĐT</th>
<th>Địa Chỉ</th>
<th>Sản Phẩm</th>
<th>Số Lượng</th>
<th>Đơn Vị</th>
<th>Tổng Tiền</th>
<th>Ngày</th>
</tr>

<?php while($r=mysqli_fetch_assoc($order_recent)){ ?>

<tr>

<td><?php echo $r['madh'] ?></td>
<td><?php echo $r['hoten'] ?></td>
<td><?php echo $r['email'] ?></td>
<td><?php echo $r['sdt'] ?></td>
<td><?php echo $r['diachi'] ?></td>
<td><?php echo $r['tensp'] ?></td>
<td><?php echo $r['soluong'] ?></td>
<td><?php echo $r['donvi'] ?></td>
<td style="color:#16a34a;font-weight:600"><?php echo number_format($r['tongtien']) ?>đ</td>
<td><?php echo $r['ngaydat'] ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>

<script>

new Chart(document.getElementById('chart'),{

type:'line',

data:{
labels:<?php echo json_encode($thang) ?>,

datasets:[{

label:'Doanh thu',

data:<?php echo json_encode($tien) ?>,

borderColor:'#16a34a',
backgroundColor:'rgba(22,163,74,0.2)',

fill:true,
tension:0.4

}]
}

})

new Chart(document.getElementById('pie'),{

type:'doughnut',

data:{
labels:<?php echo json_encode($dm) ?>,

datasets:[{

label:'Số lượng sản phẩm',

data:<?php echo json_encode($sl) ?>,

backgroundColor:[
'#16a34a',
'#f97316',
'#facc15',
'#64748b',
'#38bdf8'
]

}]
}

})

</script>

</body>
</html>