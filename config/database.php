    <?php
    $servername = "sql100.infinityfree.com";
    $username = "if0_41362398";
    $password = "nongsan123";
    $dbname = "if0_41362398_nong_san_shop_i";
    $conn = new mysqli($servername, $username, $password, $dbname);
    $conn->set_charset("utf8");
    if($conn->connect_error){
        die("Kết nối thất bại". $conn->connect_error);
    }
    ?>