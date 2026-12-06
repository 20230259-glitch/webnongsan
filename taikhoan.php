<?php
session_start();
include("config/database.php");

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$makh = $_SESSION['user_id'];

$sql = "SELECT * FROM donhang 
        WHERE makh='$makh'
        ORDER BY madh DESC";

$donhang = mysqli_query($conn,$sql);
?>

<?php include("includes/header.php"); ?>

<style>

.account-container{
margin-top:50px;
}

.profile-box{
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
margin-bottom:30px;
}

.order-table{
background:white;
border-radius:15px;
overflow:hidden;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.order-table th{
background:#2e7d32;
color:white;
}

.status{
padding:6px 12px;
border-radius:20px;
font-size:13px;
font-weight:600;
}

.status-wait{
background:#fff3cd;
color:#856404;
}

.status-ship{
background:#d1ecf1;
color:#0c5460;
}

.status-done{
background:#d4edda;
color:#155724;
}

.status-cancel{
background:#f8d7da;
color:#721c24;
}

.btn-view{
background:#1e88e5;
color:white;
border:none;
padding:6px 12px;
border-radius:6px;
text-decoration:none;
}

.btn-cancel{
background:#e53935;
color:white;
border:none;
padding:6px 12px;
border-radius:6px;
text-decoration:none;
}

</style>


<div class="container account-container">

<h3 class="mb-4">📦 Lịch sử đơn hàng</h3>

<div class="profile-box">

<b>Email:</b> <?php echo $_SESSION['user_email']; ?><br>
<b>Tên:</b> <?php echo $_SESSION['user_name']; ?>

</div>

<table class="table text-center order-table">

<tr>
<th>Mã đơn</th>
<th>Ngày đặt</th>
<th>Tổng tiền</th>
<th>Trạng thái</th>
<th>Hành động</th>
</tr>

<?php while($row=mysqli_fetch_assoc($donhang)){ ?>

<tr>

<td><?php echo $row['madh']; ?></td>

<td><?php echo $row['ngaydat']; ?></td>

<td><?php echo number_format($row['tongtien']); ?> đ</td>

<td>

<?php

$status = $row['trangthai'];

if($status == "cho_xac_nhan"){
echo "<span class='status status-wait'>Chờ xác nhận</span>";
}
elseif($status == "dang_giao"){
echo "<span class='status status-ship'>Đang giao</span>";
}
elseif($status == "da_giao"){
echo "<span class='status status-done'>Đã giao</span>";
}
elseif($status == "da_huy"){
echo "<span class='status status-cancel'>Đã hủy</span>";
}
else{
echo $status;
}

?>

</td>

<td>

<a href="chitietdon.php?id=<?php echo $row['madh']; ?>"
class="btn-view btn-sm">
Chi tiết
</a>

<?php if($row['trangthai']=="cho_xac_nhan"){ ?>

<a href="chitiet_donhang.php?id=<?php echo $row['madh']; ?>&huy=1"
class="btn-cancel btn-sm"
onclick="return confirm('Bạn muốn hủy đơn hàng này?')">
Hủy
</a>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>