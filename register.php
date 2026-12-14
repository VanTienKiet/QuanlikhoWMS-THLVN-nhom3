<?php
include 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$thong_bao = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm  = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    if ($password !== $confirm) {
        $thong_bao = "<div class='alert alert-danger py-2'>❌ Mật khẩu xác nhận không khớp!</div>";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
        if (mysqli_num_rows($check) > 0) {
            $thong_bao = "<div class='alert alert-danger py-2'>❌ Tên đăng nhập đã tồn tại!</div>";
        } else {
            $sql = "INSERT INTO users (username, password, fullname, role) VALUES ('$username', '$password', '$fullname', 'staff')";
            if (mysqli_query($conn, $sql)) {
                $thong_bao = "<div class='alert alert-success py-2'>✅ Đăng ký thành công! <a href='login.php' class='fw-bold'>Đăng nhập ngay</a></div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản - WMS Kho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width: 400px;">
        <h3 class="text-center text-primary mb-2">📦 ĐĂNG KÝ TÀI KHOẢN</h3>
        <p class="text-center text-muted mb-3">Tạo tài khoản nhân viên thủ kho</p>
        <?= $thong_bao ?>
        <form method="POST">
            <div class="mb-2">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Tên đăng nhập</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Mật khẩu</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Xác nhận mật khẩu</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100 mb-2">Đăng ký</button>
            <div class="text-center small">
                Đã có tài khoản? <a href="login.php">Đăng nhập tại đây</a>
            </div>
        </form>
    </div>
</body>
</html>