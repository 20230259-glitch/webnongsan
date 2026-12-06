
<style>
.footer-premium{
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
    padding:80px 0 30px;
    position:relative;
}
/* hiệu ứng nền mờ */
.footer-premium::before{
    content:"";
    position:absolute;
    width:500px;
    height:500px;
    background:rgba(126,217,87,0.08);
    border-radius:50%;
    top:-150px;
    right:-150px;
}

.footer-premium .container{
    position:relative;
    z-index:2;
}

/* tiêu đề */
.footer-title{
    font-weight:700;
    margin-bottom:20px;
    position:relative;
}

.footer-title::after{
    content:"";
    width:50px;
    height:3px;
    background:#7ed957;
    display:block;
    margin-top:8px;
    border-radius:5px;
}

/* thông tin */
.footer-info{
    list-style:none;
    padding:0;
}

.footer-info li{
    margin-bottom:10px;
    opacity:0.9;
    transition:0.3s;
}

.footer-info li:hover{
    opacity:1;
    padding-left:5px;
}

/* link */
.footer-links{
    list-style:none;
    padding:0;
}

.footer-links li{
    margin-bottom:12px;
}

.footer-links a{
    text-decoration:none;
    color:white;
    opacity:0.8;
    transition:0.3s;
}

.footer-links a:hover{
    opacity:1;
    color:#7ed957;
    padding-left:6px;
}

/* form email */
.footer-form{
    display:flex;
    gap:10px;
    margin-top:10px;
}

.footer-form input{
    flex:1;
    padding:12px 18px;
    border-radius:30px;
    border:none;
    outline:none;
    font-size:14px;
}

.footer-form input:focus{
    box-shadow:0 0 10px rgba(126,217,87,0.6);
}

.footer-form button{
    padding:12px 25px;
    border:none;
    border-radius:30px;
    background:linear-gradient(135deg,#3bb54a,#7ed957);
    color:white;
    font-weight:600;
    transition:0.3s;
}

.footer-form button:hover{
    transform:scale(1.05);
    box-shadow:0 10px 25px rgba(59,181,74,0.4);
}

/* social icon */
.social-icons a{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:42px;
    height:42px;
    border-radius:50%;
    background:rgba(255,255,255,0.1);
    color:white;
    font-size:18px;
    margin-right:10px;
    transition:0.3s;
}

.social-icons a:hover{
    background:#7ed957;
    color:#1b5e20;
    transform:translateY(-4px);
}

/* đường kẻ */
.footer-premium hr{
    border-color:rgba(255,255,255,0.2);
    margin:40px 0 20px;
}

/* bản quyền */
.footer-bottom{
    opacity:0.7;
    font-size:14px;
}
</style>
<!-- FOOTER PREMIUM -->

<footer class="footer-premium">

<div class="container-fluid">
<div class="container">
<div class="row gy-4">

<!-- CỘT 1 -->
<div class="col-md-4">
<h5 class="footer-title">🌿 Botanica</h5>
<p>
Chuyên cung cấp rau sạch – trái cây – gạo chất lượng cao 
từ trang trại đạt chuẩn an toàn thực phẩm.
</p>

<ul class="footer-info">
<li>📍 123 Nguyễn Văn A, Quận 1, TP.HCM</li>
<li>📞 0909 123 456</li>
<li>✉ botanica@gmail.com</li>
<li>⏰ 07:00 - 21:00 mỗi ngày</li>
</ul>
</div>

<!-- CỘT 2 -->
<div class="col-md-4">
<h5 class="footer-title">Liên kết nhanh</h5>
<ul class="footer-links">
<li><a href="index.php">Trang chủ</a></li>
<li><a href="#products">Sản phẩm</a></li>
<li><a href="#voucher-section">Ưu đãi</a></li>
<li><a href="contact.php">Liên hệ</a></li>
</ul>
</div>

<!-- CỘT 3 -->
<div class="col-md-4">
<h5 class="footer-title">📩 Nhận ưu đãi mới</h5>
<p>Đăng ký email để nhận khuyến mãi sớm nhất</p>

<form class="footer-form">
<input type="email" placeholder="Nhập email của bạn" required>
<button type="submit">Đăng ký</button>
</form>

<div class="social-icons mt-3">
<a href="#"><i class="bi bi-facebook"></i></a>
<a href="#"><i class="bi bi-instagram"></i></a>
<a href="#"><i class="bi bi-youtube"></i></a>
</div>
</div>

</div>

<hr>

<div class="text-center footer-bottom">
© <?php echo date("Y"); ?> Botanica. All rights reserved.

</div>
</div>
</div>
</footer>
<script>

document.addEventListener("DOMContentLoaded", function(){

    /* Lưu vị trí scroll trước khi submit */
    document.querySelectorAll("form").forEach(function(form){
        form.addEventListener("submit", function(){
            localStorage.setItem("scrollpos", window.scrollY);
        });
    });

    /* Khi load lại trang thì quay lại vị trí cũ */
    let pos = localStorage.getItem("scrollpos");
    if(pos){
        window.scrollTo(0, pos);
        localStorage.removeItem("scrollpos");
    }

    /* hiệu ứng navbar khi scroll */
    window.addEventListener("scroll", function(){

        let navbar = document.querySelector(".navbar");

        if(!navbar) return;

        if(window.scrollY > 50){
            navbar.classList.add("scrolled");
        }else{
            navbar.classList.remove("scrolled");
        }

    });

});

</script>