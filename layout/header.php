<?php
session_start();
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="./"><i class="bi bi-bag-check"></i> Shoe Store</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link active" href="./">Trang chủ</a></li>
        <li class="nav-item"><a class="nav-link" href="products.php">Sản phẩm</a></li>
        <li class="nav-item"><a class="nav-link" href="account/cart.php">Giỏ hàng</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">Giới thiệu</a></li>
        <li class="nav-item"><a class="nav-link" href="functions/contact.php">Liên hệ</a></li>
      </ul>

      <!-- Tìm kiếm -->
      <form class="d-flex me-3" method="GET" action="search.php">
        <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Tìm sản phẩm...">
        <button class="btn btn-outline-light btn-sm">Tìm</button>
      </form>
      
      <!-- Dropdown tài khoản -->
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <?php if(isset($_SESSION['username'])): ?>
            <!-- Khi đã đăng nhập -->
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-person"></i> <?php echo htmlspecialchars($_SESSION["full_name"]); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="account/profile.php">Thông tin cá nhân</a></li>
              <li><a class="dropdown-item" href="account/logout.php">Đăng xuất</a></li>
            </ul>
          <?php else: ?>
            <!-- Khi chưa đăng nhập -->
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-person"></i> Tài khoản
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="account/login.php">Đăng nhập</a></li>
              <li><a class="dropdown-item" href="account/register.php">Đăng ký</a></li>
            </ul>
          <?php endif; ?>
        </li>
      </ul>

    </div>
  </div>
</nav>