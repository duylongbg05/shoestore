<?php
session_start();
include("../configs/db.php");

// Lấy id sản phẩm từ URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: products.php");
    exit;
}
$id = intval($_GET['id']);

// Lấy thông tin sản phẩm
$stmt = $conn->prepare("SELECT * FROM products WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "<div class='alert alert-danger'>Sản phẩm không tồn tại!</div>";
    exit;
}

// Xử lý ảnh chính
$imgPath = $product['image'];
if (strpos($imgPath, 'http') !== 0) {
    $imgPath = "../uploads/" . $imgPath;
}
if (!file_exists(str_replace("../", "", $imgPath))) {
    $imgPath = "../assets/no-image.png"; // ảnh fallback
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($product['name']) ?> - Shoe Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<div class="container my-5">
  <div class="row">
    <!-- Ảnh sản phẩm -->
    <div class="col-md-6">
      <img src="<?= htmlspecialchars($imgPath) ?>" 
           class="img-fluid rounded shadow" 
           alt="<?= htmlspecialchars($product['name']) ?>">
    </div>

    <!-- Thông tin sản phẩm -->
    <div class="col-md-6">
      <h2><?= htmlspecialchars($product['name']) ?></h2>
      <h4 class="text-danger"><?= number_format($product['price'], 0, ',', '.') ?> VND</h4>
      <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>

      <!-- Form thêm giỏ hàng -->
      <form action="cart.php" method="GET" class="d-flex align-items-center">
        <input type="hidden" name="add" value="<?= $product['id'] ?>">
        <label for="qty" class="me-2">Số lượng:</label>
        <input type="number" name="qty" value="1" min="1" class="form-control w-25 me-3">
        <button type="submit" class="btn btn-success">
          <i class="bi bi-cart-plus"></i> Thêm giỏ hàng
        </button>
      </form>
    </div>
  </div>

  <!-- Sản phẩm liên quan -->
  <div class="mt-5">
    <h4>Sản phẩm liên quan</h4>
    <div class="row g-3">
      <?php
      $related = $conn->prepare("SELECT * FROM products WHERE id!=? LIMIT 4");
      $related->bind_param("i", $product['id']);
      $related->execute();
      $rs = $related->get_result();
      while ($row = $rs->fetch_assoc()):
          $relatedImg = $row['image'];
          if (strpos($relatedImg, 'http') !== 0) {
              $relatedImg = "../uploads/" . $relatedImg;
          }
          if (!file_exists(str_replace("../", "", $relatedImg))) {
              $relatedImg = "../assets/no-image.png";
          }
      ?>
        <div class="col-md-3">
          <div class="card h-100">
            <img src="<?= htmlspecialchars($relatedImg) ?>" 
                 class="card-img-top" 
                 alt="<?= htmlspecialchars($row['name']) ?>" 
                 style="height:180px; object-fit:cover;">
            <div class="card-body">
              <h6 class="card-title"><?= htmlspecialchars($row['name']) ?></h6>
              <p class="text-danger fw-bold"><?= number_format($row['price'],0,',','.') ?> VND</p>
              <a href="product_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">Xem</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
