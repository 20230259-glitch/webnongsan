<?php include("config/database.php"); ?>
<?php include("includes/header.php"); ?>

<style>
.shop-banner {
    background: url('assets/images/anh_chinh.jpg') center/cover no-repeat;
    height: 400px;
    position: relative;
}
.shop-banner-content h1 {
    font-size: 60px;     /* chỉnh to hơn */
    font-weight: 700;    /* đậm hơn */
    letter-spacing: 1px;
}
.shop-banner::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.4);
}
.shop-banner-content {
    position: relative;
    z-index: 2;
    color: white;
    text-align: center;
    padding-top: 100px;
    font-size: 30px; 
}
.shop-card {
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: 0.3s;
}
.shop-card:hover {
    transform: translateY(-5px);
}

.info-icon {
    font-size: 20px;
    color: #28a745;
    margin-right: 10px;
}
</style>

<!-- BANNER -->
<section class="shop-banner">
    <div class="shop-banner-content">
        <h1>🌿 Nông Sản Hữu Cơ GreenFarm</h1>
        <p>Thực phẩm sạch – An toàn – Tươi mỗi ngày</p>
    </div>
</section>

<!-- THÔNG TIN SHOP -->
<section class="py-5 bg-light">
<div class="container">
<div class="row">

<!-- ẢNH SHOP -->
<div class="col-md-6 mb-4">
    <div class="card shop-card p-3">
        <img src="assets/images/shop.jpg" class="img-fluid rounded">
    </div>
</div>

<!-- THÔNG TIN -->
<div class="col-md-6">
    <div class="card shop-card p-4 h-100">
        <h3 class="text-success mb-4">Thông Tin Cửa Hàng</h3>

       <div class="about-greenfarm">
    <h2>🌿 Giới Thiệu Về GreenFarm</h2>

    <p>
        Chúng tôi chuyên cung cấp rau củ, trái cây và các sản phẩm nông sản hữu cơ 
        đạt tiêu chuẩn chất lượng cao, được tuyển chọn kỹ lưỡng từ những trang trại uy tín trong nước.
    </p>

    <p>
        Với mong muốn mang đến cho người tiêu dùng nguồn thực phẩm 
        <strong>sạch – an toàn – giàu dinh dưỡng</strong>, 
        GreenFarm luôn đặt sức khỏe khách hàng lên hàng đầu.
    </p>

    <p>
        GreenFarm được thành lập từ năm <strong>2021</strong> với sứ mệnh xây dựng 
        hệ sinh thái thực phẩm sạch bền vững. Từ những ngày đầu hoạt động, 
        chúng tôi đã hợp tác trực tiếp với các hộ nông dân và trang trại đạt chuẩn 
        <strong>VietGAP, GlobalGAP</strong> nhằm đảm bảo quy trình sản xuất khép kín, 
        minh bạch từ khâu gieo trồng đến thu hoạch và phân phối.
    </p>

    <h3>Tất cả sản phẩm tại cửa hàng đều:</h3>
    <ul>
        <li>Không sử dụng thuốc trừ sâu hóa học độc hại</li>
        <li>Không chất bảo quản</li>
        <li>Không biến đổi gen</li>
        <li>Được kiểm định chất lượng định kỳ</li>
    </ul>

    <p>
        Chúng tôi có đầy đủ giấy phép đăng ký kinh doanh, chứng nhận vệ sinh an toàn thực phẩm 
        và các chứng nhận tiêu chuẩn chất lượng theo quy định của cơ quan chức năng.
        Điều này giúp khách hàng hoàn toàn yên tâm khi lựa chọn sản phẩm tại GreenFarm.
    </p>

    <p>
        Sau hơn 3 năm hoạt động, GreenFarm đã phục vụ hàng nghìn khách hàng tại 
        Hà Nội và các khu vực lân cận. Sự tin tưởng và ủng hộ của khách hàng 
        chính là động lực để chúng tôi không ngừng cải thiện chất lượng dịch vụ 
        và mở rộng nguồn sản phẩm mỗi ngày.
    </p>

    <p class="commit">
        <strong>
            GreenFarm cam kết mang đến cho bạn và gia đình nguồn thực phẩm tươi ngon nhất – 
            bởi chúng tôi tin rằng một cuộc sống khỏe mạnh bắt đầu từ những bữa ăn sạch.
        </strong>
    </p>
</div>
        <hr>

        <p>
            <i class="fa-solid fa-location-dot info-icon"></i>
            <strong>Địa chỉ:</strong> 123 Đường Xanh, Quận Hoàn Kiếm, Hà Nội
        </p>

        <p>
            <i class="fa-solid fa-phone info-icon"></i>
            <strong>SĐT:</strong> 0901 234 567
        </p>

        <p>
            <i class="fa-solid fa-envelope info-icon"></i>
            <strong>Email:</strong> greenfarm@gmail.com
        </p>

        <p>
            <i class="fa-solid fa-clock info-icon"></i>
            <strong>Giờ mở cửa:</strong> 7:00 - 20:00 mỗi ngày
        </p>

    </div>
</div>

</div>
</div>
</section>

<!-- GOOGLE MAP -->
<section class="pb-5">
<div class="container">
<h3 class="text-center text-success mb-4">Vị Trí Cửa Hàng</h3>

<div class="ratio ratio-16x9 shadow rounded">
<iframe 
src="https://www.google.com/maps?q=Hoan+Kiem+Hanoi&output=embed" 
allowfullscreen="">
</iframe>
</div>

</div>
</section>

<?php include("includes/footer.php"); ?>