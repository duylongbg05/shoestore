<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$base_url = '/shoe_store';

// Hiển thị tên
$display_name = isset($_SESSION['full_name']) && $_SESSION['full_name'] !== '' 
    ? $_SESSION['full_name'] 
    : (isset($_SESSION['username']) ? $_SESSION['username'] : 'Tài khoản');

// Đếm giỏ hàng
$cart_count = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $q) $cart_count += (int)$q;
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm" style="z-index:3000;">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= $base_url ?>/index.php">
      <i class="bi bi-bag-check"></i> Shoe Store
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/account/products.php">Sản phẩm</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/functions/about.php">Giới thiệu</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/functions/contact.php">Liên hệ</a></li>
      </ul>

      <!-- Tìm kiếm -->
      <form class="d-flex me-3" method="GET" action="<?= $base_url ?>/search.php">
        <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Tìm sản phẩm...">
        <button class="btn btn-outline-light btn-sm">Tìm</button>
      </form>

      <!-- Giỏ hàng -->
      <a href="<?= $base_url ?>/account/cart.php" class="text-light position-relative me-3 fs-5" title="Giỏ hàng">
        <i class="bi bi-cart3"></i>
        <?php if ($cart_count > 0): ?>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            <?= $cart_count ?>
          </span>
        <?php endif; ?>
      </a>

      <!-- Dropdown tài khoản -->
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button"
             data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person"></i> <?= htmlspecialchars($display_name) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">
            <?php if (isset($_SESSION['username'])): ?>
              <li><a class="dropdown-item" href="<?= $base_url ?>/account/profile.php">👤 Thông tin cá nhân</a></li>
              <li><a class="dropdown-item" href="<?= $base_url ?>/account/orders.php">📦 Đơn hàng</a></li>
              <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= $base_url ?>/admin/dashboard.php">⚙️ Quản trị Admin</a></li>
              <?php endif; ?>
              <li><a class="dropdown-item" href="<?= $base_url ?>/account/logout.php">🚪 Đăng xuất</a></li>
            <?php else: ?>
              <li><a class="dropdown-item" href="<?= $base_url ?>/account/login.php">🔑 Đăng nhập</a></li>
              <li><a class="dropdown-item" href="<?= $base_url ?>/account/register.php">📝 Đăng ký</a></li>
            <?php endif; ?>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>
