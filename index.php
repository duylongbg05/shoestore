<?php
session_start();
include("./configs/db.php");

// Lấy danh sách sản phẩm
$sql = "SELECT * FROM products ORDER BY created_at DESC LIMIT 8";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">  
  <title>Shoe Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <style>
  .hot-title h2 {
    font-size: 28px;
    font-weight: 700;
    text-transform: uppercase;
    color: #333;
  }

  .decor-line {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 8px;
  }

  .decor-line span {
    flex: 1;
    max-width: 100px;
    height: 2px;
    background-color: #ccc;
  }

  .decor-line i {
    color: #999;
    font-size: 14px;
  }
  .hot-title h2 {
    font-size: 32px;
    font-weight: 700;
    text-transform: uppercase;
    color: #333;
    letter-spacing: 2px;
  }

  .decor-line {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 8px;
  }

  .decor-line span {
    flex: 1;
    max-width: 100px;
    height: 2px;
    background-color: #ccc;
  }

  .decor-line i {
    color: #999;
    font-size: 14px;
  }

  .highlight {
    color: red;
  }

  .typing {
    display: inline-block;
    border-right: 2px solid black;
    white-space: nowrap;
    overflow: hidden;
  }
  </style>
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
      <img src="https://i.pinimg.com/736x/d1/2c/e1/d12ce1614109d74c5d5c9aed04f5630e.jpg" class="d-block w-100" style="height:850px; object-fit:cover;">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-5">
        <h1>Chào mừng đến với Shop Giày</h1>
        <p>Thời trang - Phong cách - Đẳng cấp</p>
      </div>
    </div>
    <div class="carousel-item" data-bs-interval="4000">
      <img src="https://i.pinimg.com/736x/99/49/6a/99496a166061ccf01d701a63d5b25c8c.jpg" class="d-block w-100" style="height:850px; object-fit:cover;">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
        <h1>Bộ sưu tập mới</h1>
        <p>Giảm giá 30% hôm nay</p>
      </div>
    </div>
    <div class="carousel-item" data-bs-interval="4000">
      <img src="https://i.pinimg.com/736x/9d/70/29/9d70296bd760bd879235eea7d12dcc90.jpg" class="d-block w-100" style="height:850px; object-fit:cover;">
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

  <!-- Tiêu đề Sản phẩm Hot -->
<div class="container my-5">
  <div class="row g-8">
    <div class="hot-title text-center my-5">
      <h2 class="fw-bold"> SẢN PHẨM HOT </h2>
      <div class="decor-line">
        <span></span>
        <i class="bi bi-diamond-fill mx-1"></i>
        <i class="bi bi-diamond-fill mx-0"></i>
        <i class="bi bi-diamond-fill mx-1"></i>
        <span></span>
      </div>
    </div>
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-md-3 col-sm-9">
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
                <a href="./account/product_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-eye"></i> Xem
                </a>
                <a href="./account/cart.php?add=<?= $row['id'] ?>" class="btn btn-sm btn-success">
                  <i class="bi bi-cart-plus"></i> Thêm giỏ
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
  </div>

  <div class="col-md-3 col-sm-9">
    <div class="card product-card">
      <img src="https://i.pinimg.com/736x/1b/09/eb/1b09ebc43d0387af563a3a852acf46f0.jpg" class="card-img-top product-img">
      <div class="card-body text-center">
        <h5 class="card-title"> Giầy đốc da nữ</h5>
        <p class="text-danger fw-bold">580,000 VND</p>

        <div class="d-flex gap-5">
          <!-- Nút thêm vào giỏ -->
          <a href="account/cart.php" class="btn btn-outline-primary btn-sm w-30">
            🛒 Thêm giỏ
          </a>

          <!-- Nút mua ngay -->
          <a href="account/checkout.php" class="btn btn-success btn-sm w-30">
            ⚡ Mua ngay
          </a>
        </div>
      </div>
    </div>
  </div>


  <div class="col-md-3 col-sm-9">
    <div class="card product-card">
      <img src="https://i.pinimg.com/736x/8e/0d/51/8e0d511629ab9e23627c0eb7b12dfb02.jpg" class="card-img-top product-img">
      <div class="card-body text-center">
        <h5 class="card-title">Sneaker Trắng</h5>
        <p class="text-danger fw-bold">1,200,000 VND</p>

        <div class="d-flex gap-5">
          <!-- Nút thêm vào giỏ -->
          <a href="account/cart.php" class="btn btn-outline-primary btn-sm w-30">
            🛒 Thêm giỏ
          </a>

          <!-- Nút mua ngay -->
          <a href="account/checkout.php" class="btn btn-success btn-sm w-30">
            ⚡ Mua ngay
          </a>
        </div>

      </div>
    </div>
  </div>

  <div class="col-md-3 col-sm-9">
    <div class="card product-card">
      <img src="https://i.pinimg.com/736x/9b/99/0f/9b990fd41d4bc87351d1238c1520b18b.jpg" class="card-img-top product-img">
      <div class="card-body text-center">
        <h5 class="card-title">Sneaker Trắng</h5>
        <p class="text-danger fw-bold">1,200,000 VND</p>

        <div class="d-flex gap-5">
          <!-- Nút thêm vào giỏ -->
          <a href="account/cart.php" class="btn btn-outline-primary btn-sm w-30">
            🛒 Thêm giỏ
          </a>

          <!-- Nút mua ngay -->
          <a href="account/checkout.php" class="btn btn-success btn-sm w-30">
            ⚡ Mua ngay
          </a>
        </div>

      </div>
    </div>
  </div>

  <div class="col-md-3 col-sm-9">
    <div class="card product-card">
      <img src="https://i.pinimg.com/736x/27/3a/bf/273abf5e8a4ab5488a9af4343c7203ce.jpg" class="card-img-top product-img">
      <div class="card-body text-center">
        <h5 class="card-title">Sneaker Trắng</h5>
        <p class="text-danger fw-bold">1,200,000 VND</p>

        <div class="d-flex gap-5">
          <!-- Nút thêm vào giỏ -->
          <a href="account/cart.php" class="btn btn-outline-primary btn-sm w-30">
            🛒 Thêm giỏ
          </a>

          <!-- Nút mua ngay -->
          <a href="account/checkout.php" class="btn btn-success btn-sm w-30">
            ⚡ Mua ngay
          </a>
        </div>

      </div>
    </div>
  </div>

  <div class="col-md-3 col-sm-9">
    <div class="card product-card">
      <img src="https://i.pinimg.com/736x/e5/a5/82/e5a582672efcf86854836a4beeec3563.jpg" class="card-img-top product-img">
      <div class="card-body text-center">
        <h5 class="card-title">Sneaker Trắng</h5>
        <p class="text-danger fw-bold">1,200,000 VND</p>

        <div class="d-flex gap-5">
          <!-- Nút thêm vào giỏ -->
          <a href="account/cart.php" class="btn btn-outline-primary btn-sm w-30">
            🛒 Thêm giỏ
          </a>

          <!-- Nút mua ngay -->
          <a href="account/checkout.php" class="btn btn-success btn-sm w-30">
            ⚡ Mua ngay
          </a>
        </div>

      </div>
    </div>
  </div>

  <div class="col-md-3 col-sm-9">
    <div class="card product-card">
      <img src="https://i.pinimg.com/1200x/37/32/6d/37326ddd522cb8c7327950eb690e6feb.jpg" class="card-img-top product-img">
      <div class="card-body text-center">
        <h5 class="card-title">Sneaker Trắng</h5>
        <p class="text-danger fw-bold">1,200,000 VND</p>

        <div class="d-flex gap-5">
          <!-- Nút thêm vào giỏ -->
          <a href="account/cart.php" class="btn btn-outline-primary btn-sm w-30">
            🛒 Thêm giỏ
          </a>

          <!-- Nút mua ngay -->
          <a href="account/checkout.php" class="btn btn-success btn-sm w-30">
            ⚡ Mua ngay
          </a>
        </div>

      </div>
    </div>
  </div>


<!-- Tiêu đề Sản phẩm Hot -->
  <div class="hot-title text-center my-5">
    <h2> SẢN PHẨM <span id="dynamic" class="highlight typing"></span></h2>
    <div class="decor-line">
      <span></span>
      <i class="bi bi-diamond-fill mx-1"></i>
      <i class="bi bi-diamond-fill mx-0"></i>
      <i class="bi bi-diamond-fill mx-1"></i>
      <span></span>
    </div>
  </div>

<?php 
// Mảng các tiêu đề muốn hiển thị động
$titles = ["DEAL NGON", "BÁN CHẠY", "MỚI VỀ", "GIÁ SỐC"];
?>

<script>
// Lấy danh sách từ PHP ra JS
let titles = <?php echo json_encode($titles); ?>;
let index = 0;
let element = document.getElementById("dynamic");
let speed = 100; // tốc độ gõ
let eraseSpeed = 50; // tốc độ xóa
let delay = 1000; // thời gian dừng giữa các từ

function typeText(text, i) {
  if (i < text.length) {
    element.innerHTML = text.substring(0, i+1);
    setTimeout(() => typeText(text, i+1), speed);
  } else {
    setTimeout(() => eraseText(text, text.length - 1), delay);
  }
}

function eraseText(text, i) {
  if (i >= 0) {
    element.innerHTML = text.substring(0, i);
    setTimeout(() => eraseText(text, i-1), eraseSpeed);
  } else {
    index = (index + 1) % titles.length;
    typeText(titles[index], 0);
  }
}

// Bắt đầu hiệu ứng
typeText(titles[index], 0);
</script>

 
 <div class="col-md-3 col-sm-9">
  <div class="card product-card">
    <img src="https://i.pinimg.com/1200x/93/a8/1a/93a81a48caa01c993087050e2fb147bc.jpg" class="card-img-top product-img">
    <div class="card-body text-center">
      <h5 class="card-title">Sneaker Trắng</h5>
      <p class="text-danger fw-bold">1,200,000 VND</p>

      <div class="d-flex gap-5">
        <!-- Nút thêm vào giỏ -->
        <a href="account/cart.php" class="btn btn-outline-primary btn-sm w-30">
          🛒 Thêm giỏ
        </a>

        <!-- Nút mua ngay -->
        <a href="account/checkout.php" class="btn btn-success btn-sm w-30">
          ⚡ Mua ngay
        </a>
      </div>

    </div>
  </div>
</div>

 <div class="col-md-3 col-sm-9">
  <div class="card product-card">
    <img src="https://i.pinimg.com/1200x/a3/d8/33/a3d833ae8f2d293326dd998b4131699f.jpg" class="card-img-top product-img">
    <div class="card-body text-center">
      <h5 class="card-title">Sneaker Trắng</h5>
      <p class="text-danger fw-bold">1,200,000 VND</p>

      <div class="d-flex gap-5">
        <!-- Nút thêm vào giỏ -->
        <a href="account/cart.php" class="btn btn-outline-primary btn-sm w-30">
          🛒 Thêm giỏ
        </a>

        <!-- Nút mua ngay -->
        <a href="account/checkout.php" class="btn btn-success btn-sm w-30">
          ⚡ Mua ngay
        </a>
      </div>

    </div>
  </div>
</div>

 <div class="col-md-3 col-sm-9">
  <div class="card product-card">
    <img src="https://i.pinimg.com/1200x/1b/61/b2/1b61b29d62ac9ee0b830c70935162bc9.jpg" class="card-img-top product-img">
    <div class="card-body text-center">
      <h5 class="card-title">Sneaker Trắng</h5>
      <p class="text-danger fw-bold">1,200,000 VND</p>

      <div class="d-flex gap-5">
        <!-- Nút thêm vào giỏ -->
        <a href="account/cart.php" class="btn btn-outline-primary btn-sm w-30">
          🛒 Thêm giỏ
        </a>

        <!-- Nút mua ngay -->
        <a href="account/checkout.php" class="btn btn-success btn-sm w-30">
          ⚡ Mua ngay
        </a>
      </div>

    </div>
  </div>
</div>

<div class="col-md-3 col-sm-9">
  <div class="card product-card">
    <img src="https://i.pinimg.com/736x/80/9d/7a/809d7ae41e3612b65ac80ab11647b132.jpg" class="card-img-top product-img">
    <div class="card-body text-center">
      <h5 class="card-title">Sneaker Trắng</h5>
      <p class="text-danger fw-bold">1,200,000 VND</p>

      <div class="d-flex gap-5">
        <!-- Nút thêm vào giỏ -->
        <a href="account/cart.php" class="btn btn-outline-primary btn-sm w-30">
          🛒 Thêm giỏ
        </a>

        <!-- Nút mua ngay -->
        <a href="../account/checkout.php" class="btn btn-success btn-sm w-30">
          ⚡ Mua ngay
        </a>
      </div>

    </div>
  </div>
</div>


<link rel="stylesheet" href="../assets/css/style.css">
<?php include("layout/footer.php") ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
