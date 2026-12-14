<?php
include 'config.php';

$thong_bao = "";

// Xử lý thêm sản phẩm mới
if (isset($_POST['add_product'])) {
    $ma_sp = mysqli_real_escape_string($conn, $_POST['ma_sp']);
    $ten_sp = mysqli_real_escape_string($conn, $_POST['ten_sp']);
    $don_vi = mysqli_real_escape_string($conn, $_POST['don_vi']);
    $so_luong = (int)$_POST['so_luong'];
    $gia_nhap = (float)$_POST['gia_nhap'];
    $vi_tri = mysqli_real_escape_string($conn, $_POST['vi_tri']);
    $han_su_dung = !empty($_POST['han_su_dung']) ? "'" . $_POST['han_su_dung'] . "'" : "NULL";

    $sql = "INSERT INTO products (ma_sp, ten_sp, don_vi, so_luong, gia_nhap, vi_tri, han_su_dung) 
            VALUES ('$ma_sp', '$ten_sp', '$don_vi', $so_luong, $gia_nhap, '$vi_tri', $han_su_dung)";
    
    if (mysqli_query($conn, $sql)) {
        $thong_bao = "<div class='alert alert-success'>✅ Thêm sản phẩm thành công!</div>";
    } else {
        $thong_bao = "<div class='alert alert-danger'>❌ Lỗi: Mã sản phẩm đã tồn tại!</div>";
    }
}

// Xử lý xóa sản phẩm
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    header("Location: products.php");
    exit();
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>WMS - Quản lý Sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid">
    <div class="row min-vh-100">
        <!-- Sidebar -->
        <div class="col-md-2 bg-dark text-white p-3">
            <h4 class="text-center border-bottom pb-3">📦 WMS KHO</h4>
            <ul class="nav flex-column mt-3">
                <li class="nav-item mb-2"><a href="index.php" class="nav-link text-white">🏠 Tổng quan</a></li>
                <li class="nav-item mb-2"><a href="products.php" class="nav-link active bg-primary text-white rounded">📋 Sản phẩm</a></li>
                <li class="nav-item mb-2"><a href="import.php" class="nav-link text-white">📥 Nhập kho</a></li>
                <li class="nav-item mb-2"><a href="export.php" class="nav-link text-white">📤 Xuất kho</a></li>
            </ul>
        </div>

        <!-- Nội dung chính -->
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Quản lý Danh mục Sản phẩm</h3>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>

            <?= $thong_bao ?>

            <!-- Form thêm sản phẩm -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white fw-bold">+ Thêm Sản Phẩm Mới</div>
                <div class="card-body">
                    <form method="POST" class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label">Mã SP</label>
                            <input type="text" name="ma_sp" class="form-control" placeholder="SP001" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tên sản phẩm</label>
                            <input type="text" name="ten_sp" class="form-control" placeholder="VD: Gạo ST25" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Đơn vị tính</label>
                            <input type="text" name="don_vi" class="form-control" placeholder="kg, thùng, chai" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Số lượng</label>
                            <input type="number" name="so_luong" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Giá nhập (VNĐ)</label>
                            <input type="number" name="gia_nhap" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Vị trí kệ</label>
                            <input type="text" name="vi_tri" class="form-control" placeholder="VD: Kệ A1-01">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Hạn sử dụng</label>
                            <input type="date" name="han_su_dung" class="form-control">
                        </div>
                        <div class="col-md-6 d-flex align-items-end justify-content-end">
                            <button type="submit" name="add_product" class="btn btn-success px-4">Lưu Sản Phẩm</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Danh sách sản phẩm -->
            <div class="card shadow-sm">
                <div class="card-header fw-bold d-flex justify-content-between align-items-center">
                    <span>Danh Sách Sản Phẩm Trong Kho</span>
                    <input type="text" id="searchInput" class="form-control form-control-sm w-25" placeholder="🔍 Tìm mã hoặc tên SP...">
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Mã SP</th>
                                <th>Tên sản phẩm</th>
                                <th>ĐVT</th>
                                <th>Tồn kho</th>
                                <th>Giá nhập</th>
                                <th>Vị trí</th>
                                <th>Hạn sử dụng</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($products)): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($row['ma_sp']) ?></strong></td>
                                <td><?= htmlspecialchars($row['ten_sp']) ?></td>
                                <td><?= htmlspecialchars($row['don_vi']) ?></td>
                                <td class="fw-bold"><?= $row['so_luong'] ?></td>
                                <td><?= number_format($row['gia_nhap']) ?> đ</td>
                                <td><?= htmlspecialchars($row['vi_tri']) ?></td>
                                <td><?= $row['han_su_dung'] ? date('d/m/Y', strtotime($row['han_su_dung'])) : '---' ?></td>
                                <td>
                                    <?php if ($row['so_luong'] == 0): ?>
                                        <span class="badge bg-danger">Hết hàng</span>
                                    <?php elseif ($row['so_luong'] <= 10): ?>
                                        <span class="badge bg-warning text-dark">Sắp hết</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Còn hàng</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="products.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa sản phẩm này?')">🗑️ Xóa</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    document.querySelectorAll('table tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
    });
});
</script>
</body>
</html>