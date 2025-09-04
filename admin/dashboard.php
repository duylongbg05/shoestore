<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
  <h2>👋 Xin chào, <?= $_SESSION['admin_name'] ?> (Admin)</h2>
  <ul>
    <li><a href="products.php">Quản lý sản phẩm</a></li>
    <li><a href="orders.php">Quản lý đơn hàng</a></li>
    <li><a href="users.php">Quản lý tài khoản</a></li>
    <li><a href="logout.php">Đăng xuất</a></li>
  </ul>
</div>
</body>
</html>
