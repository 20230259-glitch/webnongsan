<?php include("includes/header.php"); ?>

<style>
.page-banner {
    background: url('assets/images/page.jpg') center/cover no-repeat;
    height: 500px;
    position: relative;
}
.page-banner::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.5);
}
.page-banner-content {
    position: relative;
    z-index: 2;
    color: white;
    text-align: center;
    padding-top: 120px;
}
.social-icon {
    font-size: 22px;
    margin: 10px;
    color: #28a745;
    transition: 0.3s;
}
.social-icon:hover {
    color: #198754;
    transform: scale(1.2);
}
.team-card {
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: 0.3s;
}
.team-card:hover {
    transform: translateY(-5px);
}
</style>

<!-- BANNER -->
<section class="page-banner">
    <div class="page-banner-content">
        <h1 class="display-4 fw-bold">🌿 Botanica Organic</h1>
        <p>Fresh • Healthy • Natural</p>
    </div>
</section>

<!-- GIỚI THIỆU -->
<section class="py-5 bg-light">
<div class="container text-center">
    <h2 class="text-success mb-4">Về Chúng Tôi</h2>
    <p class="lead">
        Botanica là cửa hàng chuyên cung cấp nông sản hữu cơ chất lượng cao,
        cam kết mang đến nguồn thực phẩm sạch – an toàn – giàu dinh dưỡng.
    </p>

    <div class="mt-4">
        <a href="#" class="social-icon"><i class="fab fa-facebook"></i></a>
        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
        <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
        <a href="#" class="social-icon"><i class="fab fa-tiktok"></i></a>
    </div>
</div>
</section>

<!-- ĐỘI NGŨ -->
<section class="py-5">
<div class="container">
    <h2 class="text-center text-success mb-5">Đội Ngũ Của Chúng Tôi</h2>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card team-card p-3 text-center">
                <img src="assets/images/hin.jpg" class="img-fluid rounded-circle mb-3" width="150">
                <h5>Ngọ Thu Hiền</h5>
                <p class="text-muted">Founder & CEO</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card team-card p-3 text-center">
                <img src="assets/images/chinh.jpg" class="img-fluid rounded-circle mb-3" width="150">
                <h5>Nguyễn Thị Lan Chinh</h5>
                <p class="text-muted">Marketing Manager</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card team-card p-3 text-center">
                <img src="assets/images/khanh.jpg" class="img-fluid rounded-circle mb-3" width="150">
                <h5>Nguyễn Quốc Khánh</h5>
                <p class="text-muted">Quality Control</p>
            </div>
        </div>
    </div>
</div>
</section>

<?php include("includes/footer.php"); ?>