<?php
session_start();
include("../configs/db.php");

// Lấy danh sách sản phẩm
$sql = "SELECT * FROM products ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Sản phẩm - Shoe Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<?php include("../layout/header.php") ?>
<div class="container my-5">
  <h2 class="text-center mb-4"> Danh sách sản phẩm</h2>

  <div class="row g-4">
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-md-3">
          <div class="card h-100 shadow-sm">
            <?php 
              $imgPath = $row['image'];
              // Nếu image không phải link http thì gắn thêm thư mục uploads
              if (strpos($imgPath, 'http') !== 0) {
                  $imgPath = "../uploads/" . $imgPath;
              }
            ?>
            <img src="<?= htmlspecialchars($imgPath) ?>" 
                 class="card-img-top" 
                 alt="<?= htmlspecialchars($row['name']) ?>" 
                 style="height:200px; object-fit:cover;">

            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
              <p class="card-text text-danger fw-bold">
                <?= number_format($row['price'], 0, ',', '.') ?> VND
              </p>
              <p class="card-text text-muted small">
                <?= htmlspecialchars(substr($row['description'],0,60)) ?>...
              </p>
              <div class="mt-auto d-flex justify-content-between">
                <a href="product_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-eye"></i> Xem
                </a>
                <a href="cart.php?add=<?= $row['id'] ?>" class="btn btn-sm btn-success">
                  <i class="bi bi-cart-plus"></i> Thêm giỏ
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-12">
        <div class="alert alert-info">Hiện chưa có sản phẩm nào.</div>
      </div>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
