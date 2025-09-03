<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Shoe Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<?php include("layout/header.php") ?>

<!-- Banner Carousel -->
<div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="2"></button>
  </div>

  <div class="carousel-inner">
    <div class="carousel-item active" data-bs-interval="4000">
      <img src="https://i.pinimg.com/736x/d1/2c/e1/d12ce1614109d74c5d5c9aed04f5630e.jpg" class="d-block w-100" style="height:650px; object-fit:cover;">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
        <h1>Chào mừng đến với Shop Giày</h1>
        <p>Thời trang - Phong cách - Đẳng cấp</p>
      </div>
    </div>
    <div class="carousel-item" data-bs-interval="4000">
      <img src="https://i.pinimg.com/736x/99/49/6a/99496a166061ccf01d701a63d5b25c8c.jpg" class="d-block w-100" style="height:650px; object-fit:cover;">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
        <h1>Bộ sưu tập mới</h1>
        <p>Giảm giá 30% hôm nay</p>
      </div>
    </div>
    <div class="carousel-item" data-bs-interval="4000">
      <img src="https://i.pinimg.com/736x/9d/70/29/9d70296bd760bd879235eea7d12dcc90.jpg" class="d-block w-100" style="height:650px; object-fit:cover;">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
        <h1>Phong cách trẻ trung</h1>
        <p>Mua ngay để nhận ưu đãi</p>
      </div>
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>



<!-- Sản phẩm nổi bật -->
<div class="container my-5">
  <h2 class="text-center mb-4">🔥 Sản phẩm nổi bật</h2>
  <div class="row g-4">

    <div class="col-md-3 col-sm-6">
      <div class="card product-card">
        <img src="https://via.placeholder.com/300x200" class="card-img-top product-img">
        <div class="card-body text-center">
          <h5 class="card-title">Sneaker Trắng</h5>
          <p class="text-danger fw-bold">1,200,000 VND</p>
          <a href="cart.php?add=1" class="btn btn-primary btn-sm w-100">🛒 Mua ngay</a>
        </div>
      </div>
    </div>

    <!-- Thêm sp khác tương tự -->
  </div>
</div>

<?php include("layout/footer.php") ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
