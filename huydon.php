<?php
session_start();
include("config/database.php");

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$madh = $_GET['id'];

mysqli_query($conn,"
UPDATE donhang
SET trangthai='da_huy'
WHERE madh='$madh'
");

header("Location: taikhoan.php");
?>