<?php include("includes/header.php"); ?>

<style>
/* ===== GENERAL ===== */
body{
    font-family: 'Poppins', sans-serif;
    background-color:#f8f9fa;
}

/* ===== ULTRA PREMIUM BLOG BANNER ===== */

.blog-banner{
    position:relative;
    height:580px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:white;
    overflow:hidden;
    background:linear-gradient(-45deg,#0f2027,#203a43,#2c5364,#198754);
    background-size:400% 400%;
    animation:gradientMove 12s ease infinite;
}

/* animation gradient */
@keyframes gradientMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* overlay làm mềm */
.blog-banner::before{
    content:"";
    position:absolute;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    top:0;
    left:0;
}

/* nội dung */
.blog-banner-content{
    position:relative;
    z-index:2;
    max-width:800px;
    animation:fadeUp 1.2s ease;
}

@keyframes fadeUp{
    from{opacity:0; transform:translateY(40px);}
    to{opacity:1; transform:translateY(0);}
}

.blog-banner h1{
    font-size:60px;
    font-weight:800;
    margin-bottom:20px;
}

.blog-banner p{
    font-size:20px;
    opacity:0.9;
    margin-bottom:30px;
}

/* nút */
.banner-btn{
    padding:14px 40px;
    border-radius:50px;
    font-weight:600;
    border:none;
    background:white;
    color:#198754;
    transition:0.4s;
}

.banner-btn:hover{
    background:#198754;
    color:white;
    transform:translateY(-4px);
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}


/* hạt sáng */
.blog-banner span{
    position:absolute;
    width:8px;
    height:8px;
    background:white;
    border-radius:50%;
    opacity:0.6;
    animation:float 10s linear infinite;
}

@keyframes float{
    0%{transform:translateY(0); opacity:0;}
    50%{opacity:0.8;}
    100%{transform:translateY(-800px); opacity:0;}
}

/* wave */
.blog-banner-wave{
    position:absolute;
    bottom:-1px;
    width:100%;
}
/* ===== VIDEO SECTION ===== */
.video-section{
    background:white;
    border-radius:20px;
    padding:40px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

/* ===== BLOG CARD ===== */
.blog-card {
    border:none;
    border-radius:20px;
    overflow:hidden;
    transition:all 0.4s ease;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    background:white;
}

.blog-card img{
    height:220px;
    object-fit:cover;
    transition:0.4s;
}

.blog-card:hover img{
    transform:scale(1.05);
}

.blog-card:hover {
    transform:translateY(-10px);
    box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

.blog-card h5{
    font-weight:600;
    margin-top:10px;
}

.blog-card p{
    color:#666;
    font-size:14px;
}

.blog-card .btn{
    border-radius:30px;
    padding:6px 18px;
}

/* ===== SECTION TITLE ===== */
.section-title{
    font-weight:700;
    position:relative;
    display:inline-block;
}

.section-title::after{
    content:"";
    width:60%;
    height:3px;
    background:#198754;
    position:absolute;
    bottom:-8px;
    left:20%;
}

/* ===== MAGAZINE LAYOUT ===== */

.magazine-hero{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:25px;
    margin-bottom:60px;
}

.magazine-big{
    position:relative;
    overflow:hidden;
    border-radius:20px;
}

.magazine-big img{
    width:100%;
    height:450px;
    object-fit:cover;
    transition:0.5s;
}

.magazine-big:hover img{
    transform:scale(1.08);
}

.magazine-overlay{
    position:absolute;
    bottom:0;
    left:0;
    width:100%;
    padding:40px;
    background:linear-gradient(to top,rgba(0,0,0,0.85),transparent);
    color:white;
}

.magazine-overlay h2{
    font-weight:700;
    font-size:28px;
}

.magazine-side{
    display:flex;
    flex-direction:column;
    gap:25px;
}

.magazine-small{
    position:relative;
    border-radius:20px;
    overflow:hidden;
}

.magazine-small img{
    width:100%;
    height:212px;
    object-fit:cover;
    transition:0.5s;
}

.magazine-small:hover img{
    transform:scale(1.1);
}

.magazine-small .overlay{
    position:absolute;
    bottom:0;
    left:0;
    width:100%;
    padding:20px;
    background:linear-gradient(to top,rgba(0,0,0,0.85),transparent);
    color:white;
    font-size:14px;
}

/* ===== GRID POSTS ===== */

.magazine-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:30px;
}

.mag-card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    transition:0.4s;
}

.mag-card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.mag-card-content{
    padding:20px;
}

.mag-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

.mag-card h5{
    font-weight:600;
}

.mag-meta{
    font-size:13px;
    color:#888;
    margin-bottom:8px;
}
</style>

<!-- BANNER -->
<section class="blog-banner">

    <!-- hạt sáng -->
    <span style="left:5%; animation-delay:0s;"></span>
<span style="left:15%; animation-delay:2s;"></span>
<span style="left:30%; animation-delay:4s;"></span>
<span style="left:45%; animation-delay:1s;"></span>
<span style="left:60%; animation-delay:3s;"></span>
<span style="left:75%; animation-delay:5s;"></span>
<span style="left:90%; animation-delay:2s;"></span>

    <div class="blog-banner-content">
        <h1>🌿 Blog Nông Sản Botanica</h1>
        <p>
            Kiến thức nông sản hữu cơ – bí quyết chăm sóc cây trồng 
            và hành trình từ trang trại đến bàn ăn.
        </p>

        <a href="#blog-posts" class="banner-btn">Khám phá</a>

       
    </div>

    <div class="blog-banner-wave">
        <svg viewBox="0 0 1440 320">
            <path fill="#f8f9fa"
            d="M0,192L60,197.3C120,203,240,213,360,197.3C480,181,600,139,720,144C840,149,960,203,1080,224C1200,245,1320,235,1380,229.3L1440,224L1440,320L0,320Z">
            </path>
        </svg>
    </div>

</section>

<!-- VIDEO SECTION -->
 <section class="magazine-section" id="blog-posts">
<section class="py-5 bg-light">
<div class="container">
<h2 class="text-success text-center mb-4">🎥 Video Quy Trình Sản Xuất</h2>

<div class="ratio ratio-16x9 shadow rounded">
 <iframe 
        src="https://www.youtube.com/embed/80A_6xZGuvs" 
        title="YouTube video"
        allowfullscreen></iframe>
</div>

<p class="mt-4 text-center">
    Video ghi lại quá trình chăm sóc, thu hoạch và kiểm định chất lượng 
    nông sản hữu cơ tại trang trại của Botanica.
</p>

</div>
</section>

<section class="py-5">
<div class="container">

<!-- HERO MAGAZINE -->
<div class="magazine-hero">

<!-- BÀI LỚN -->
<div class="magazine-big">
    <img src="assets/images/4.jpg">
    <div class="magazine-overlay">
        <div class="mag-meta">📅 20/02/2026 • 👁 1,245 lượt xem</div>
        <h2>Hành Trình Từ Trang Trại Đến Bàn Ăn</h2>
        <p>Quy trình khép kín đảm bảo nông sản luôn tươi sạch.</p>
    </div>
</div>

<!-- 2 BÀI NHỎ -->
<div class="magazine-side">

    <div class="magazine-small">
        <img src="assets/images/1.jpg">
        <div class="overlay">
            📅 18/02/2026<br>
            Quy Trình Trồng Rau Hữu Cơ
        </div>
    </div>

    <div class="magazine-small">
        <img src="assets/images/2.jpg">
        <div class="overlay">
            📅 15/02/2026<br>
            Lợi Ích Của Trái Cây Hữu Cơ
        </div>
    </div>

</div>
</div>


<!-- GRID BÀI VIẾT -->
<h3 class="mb-4 text-success">📰 Bài Viết Mới Nhất</h3>

   
<div class="magazine-grid">

<div class="mag-card">
    <img src="assets/images/3.jpg">
    <div class="mag-card-content">
        <div class="mag-meta">📅 14/02/2026 • 👁 540 lượt xem</div>
        <h5>Chăm Sóc Cây Trồng Tự Nhiên</h5>
        <p>Ứng dụng phương pháp sinh học an toàn cho sức khỏe.</p>
    </div>
</div>

<div class="mag-card">
    <img src="assets/images/5.jpg">
    <div class="mag-card-content">
        <div class="mag-meta">📅 10/02/2026 • 👁 430 lượt xem</div>
        <h5>Tiêu Chuẩn Nông Sản Hữu Cơ</h5>
        <p>Quy định kiểm định chất lượng nghiêm ngặt trước khi bán.</p>
    </div>
</div>

<div class="mag-card">
    <img src="assets/images/2.jpg">
    <div class="mag-card-content">
        <div class="mag-meta">📅 05/02/2026 • 👁 390 lượt xem</div>
        <h5>Bảo Quản Trái Cây Đúng Cách</h5>
        <p>Giữ được độ tươi ngon và dinh dưỡng lâu hơn.</p>
    </div>
</div>
 
</section>
</div>

</div>
</section>


<?php include("includes/footer.php"); ?>