<?php
include("config/database.php");
include("includes/header.php");

$id = $_GET['id'];
$sql = "SELECT * FROM sanpham WHERE masp=$id";
$row = mysqli_fetch_assoc(mysqli_query($conn,$sql));
?>

<h2>
<?php echo $row['tensp']; ?>

<?php if($row['soluong'] <= 0){ ?>
<span style="color:red;">(Hết hàng)</span>

<?php } elseif($row['soluong'] <= 5){ ?>
<span style="color:orange;">(⚠ Sắp hết hàng)</span>
<?php } ?>

</h2>

<p><?php echo $row['mota']; ?></p>

<p class="price">
<?php echo number_format($row['gia']); ?> VNĐ
</p>

<p>
Tồn kho: <?php echo $row['soluong']; ?>
</p>

<?php if($row['soluong'] > 0){ ?>

<form method="post" action="them_giohang.php">
    <input type="hidden" name="masp" value="<?php echo $row['masp']; ?>">

    Số lượng:
    <input type="number" 
           name="soluong" 
           value="1" 
           min="1" 
           max="<?php echo $row['soluong']; ?>">

    <button class="btn btn-success">
        Thêm vào giỏ
    </button>
</form>

<?php } else { ?>

<button class="btn btn-secondary" disabled>
Hết hàng
</button>

<?php } ?>

<?php include("includes/footer.php"); ?>