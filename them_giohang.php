<?php
session_start();

/* Tạo giỏ hàng nếu chưa có */
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

/* ===== XỬ LÝ TỪ LINK (plus / minus / remove) ===== */
if(isset($_GET['masp'])){

    $masp = (int)$_GET['masp'];
    $type = $_GET['type'] ?? '';

    switch($type){

        case "plus":
            $_SESSION['cart'][$masp] = ($_SESSION['cart'][$masp] ?? 0) + 1;
        break;

        case "minus":
            if(isset($_SESSION['cart'][$masp])){
                $_SESSION['cart'][$masp]--;

                if($_SESSION['cart'][$masp] <= 0){
                    unset($_SESSION['cart'][$masp]);
                }
            }
        break;

        case "remove":
            unset($_SESSION['cart'][$masp]);
        break;
    }

    echo "success";
    exit();
}


/* ===== Thêm sản phẩm từ FORM (POST) ===== */
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

/* ===== thêm từ ajax ===== */

if(isset($_POST['masp'])){

    $masp = (int)$_POST['masp'];

    if(isset($_SESSION['cart'][$masp])){
        $_SESSION['cart'][$masp] += 1;
    }else{
        $_SESSION['cart'][$masp] = 1;
    }

    // chỉ đếm số loại sản phẩm
    echo count($_SESSION['cart']);

    exit();
}
?>