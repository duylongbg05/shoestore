<?php
session_start();
include("../includes/db.php");

// Nếu đã đăng nhập thì quay về
if (isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);

    if ($password !== $confirm) {
        $error = "Mật khẩu nhập lại không khớp!";
    } else {
        // kiểm tra email tồn tại chưa
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $check = $stmt->get_result()->fetch_assoc();

        if ($check) {
            $error = "Email đã tồn tại!";
        } else {
            // thêm user mới
            $stmt = $conn->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'user')");
            $stmt->bind_param("ss", $email, $password); // bạn có thể đổi sang password_hash() để bảo mật
            if ($stmt->execute()) {
                $_SESSION['username'] = $email;
                $_SESSION['role'] = "user";
                header("Location: ../index.php");
                exit;
            } else {
                $error = "Có lỗi xảy ra, vui lòng thử lại!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng ký</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
  <div class="card shadow p-4" style="width:420px;">
    <h3 class="text-center">📝 Đăng ký</h3>
    <?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Mật khẩu</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Nhập lại mật khẩu</label>
        <input type="password" name="confirm" class="form-control" required>
      </div>
      <button class="btn btn-success w-100">Đăng ký</button>
      <p class="text-center mt-3">Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
    </form>
  </div>
</div>
</body>
</html>
