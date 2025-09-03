<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Shoe Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    /* Navbar fix */
    .navbar { box-shadow: 0 2px 4px rgba(0,0,0,0.1); }

    /* Banner carousel */
    .carousel-item img {
      height: 600px;
      object-fit: cover;
    }
    .carousel-caption {
      background: rgba(0,0,0,0.5);
      border-radius: 10px;
    }

    /* Product card */
    .product-card { transition: transform 0.3s, box-shadow 0.3s; }
    .product-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    }
    .product-img {
      height: 220px;
      object-fit: cover;
    }

    /* Footer */
    .footer { background:#222; color:#bbb; }
    .footer a { color:#bbb; text-decoration:none; }
    .footer a:hover { color:#fff; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-bag-check"></i> Shoe Store</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Trang chủ</a></li>
        <li class="nav-item"><a class="nav-link" href="products.php">Sản phẩm</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php">Giỏ hàng</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">Giới thiệu</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Liên hệ</a></li>
      </ul>

      <!-- Tìm kiếm -->
      <form class="d-flex me-3" method="GET" action="search.php">
        <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Tìm sản phẩm...">
        <button class="btn btn-outline-light btn-sm">Tìm</button>
      </form>

      <!-- Dropdown tài khoản -->
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-person"></i> Tài khoản
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="account/login.php">Đăng nhập</a></li>
            <li><a class="dropdown-item" href="account/register.php">Đăng ký</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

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

<!-- Footer -->
<footer class="footer py-4">
  <div class="container text-center">
    <p>© 2025 Shoe Store. All rights reserved.</p>
    <p>
      <a href="#"><i class="bi bi-facebook me-2"></i></a>
      <a href="#"><i class="bi bi-instagram me-2"></i></a>
      <a href="#"><i class="bi bi-envelope"></i></a>
    </p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
