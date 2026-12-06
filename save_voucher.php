<?php
session_start();
include "config.php";

if(isset($_POST['voucher_id'])){
    $voucher_id = $_POST['voucher_id'];
    $user_id = $_SESSION['user_id'];

    // Kiểm tra đã lưu chưa
    $check = mysqli_query($conn, 
        "SELECT * FROM voucher_usage 
         WHERE user_id='$user_id' AND voucher_id='$voucher_id'"
    );

    if(mysqli_num_rows($check) > 0){
        echo "exists";
        exit;
    }

    // Lưu vào DB
    mysqli_query($conn,
        "INSERT INTO voucher_usage (user_id, voucher_id) 
         VALUES ('$user_id','$voucher_id')"
    );

    echo "success";
}
?>