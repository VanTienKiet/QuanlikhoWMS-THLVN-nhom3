<?php
include 'config.php';

$thong_bao = "";

// Xóa lịch sử phiếu nhập
if (isset($_GET['delete_id'])) {
    $del_id = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM phieu_nhap WHERE id = $del_id");
    header("Location: import.php");
    exit();
}

// Xử lý khi bấm Xác nhận Nhập Kho
if (isset($_POST['confirm_import'])) {
    $ma_phieu = $_POST['ma_phieu'];
    $ngay_nhap = $_POST['ngay_nhap'];
    $nha_cung_cap = $_POST['nha_cung_cap'];
    $product_id = (int)$_POST['product_id'];
    $so_luong_nhap = (int)$_POST['so_luong_nhap'];
    $don_gia = (float)$_POST['don_gia'];
    $ghi_chu = $_POST['ghi_chu'];

    $check_sp = mysqli_query($conn, "SELECT ma_sp, ten_sp, don_vi FROM products WHERE id = $product_id");
    $sp = mysqli_fetch_assoc($check_sp);

    if (!$sp) {
        $thong_bao = "<div class='alert alert-danger'>❌ Vui lòng chọn sản phẩm hợp lệ!</div>";
    } else {
        $ten_sp_luu = "[{$sp['ma_sp']}] {$sp['ten_sp']} ({$sp['don_vi']})";
        $tong_tien = $so_luong_nhap * $don_gia;

        $sql_phieu = "INSERT INTO phieu_nhap (ma_phieu, ngay_nhap, nha_cung_cap, ten_sp, so_luong_nhap, tong_tien, ghi_chu) 
                      VALUES ('$ma_phieu', '$ngay_nhap', '$nha_cung_cap', '$ten_sp_luu', $so_luong_nhap, $tong_tien, '$ghi_chu')";
        
        if (mysqli_query($conn, $sql_phieu)) {
            $sql_update = "UPDATE products SET so_luong = so_luong + $so_luong_nhap WHERE id = $product_id";
            mysqli_query($conn, $sql_update);
            $thong_bao = "<div class='alert alert-success'>✅ Nhập kho thành công! Đã cộng thêm <b>$so_luong_nhap {$sp['don_vi']}</b> vào tồn kho.</div>";
        } else {
            $thong_bao = "<div class='alert alert-danger'>❌ Lỗi: Mã phiếu có thể đã tồn tại!</div>";
        }
    }
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY ten_sp ASC");
$history = mysqli_query($conn, "SELECT * FROM phieu_nhap ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>WMS - Phiếu Nhập Kho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid">
    <div class="row min-vh-100">
        <div class="col-md-2 bg-dark text-white p-3">
            <h4 class="text-center border-bottom pb-3">📦 WMS KHO</h4>
            <ul class="nav flex-column mt-3">
                <li class="nav-item mb-2"><a href="index.php" class="nav-link text-white">🏠 Tổng quan</a></li>
                <li class="nav-item mb-2"><a href="products.php" class="nav-link text-white">📋 Sản phẩm</a></li>
                <li class="nav-item mb-2"><a href="import.php" class="nav-link active bg-primary text-white rounded">📥 Nhập kho</a></li>
                <li class="nav-item mb-2"><a href="export.php" class="nav-link text-white">📤 Xuất kho</a></li>
            </ul>
        </div>

        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Phiếu Nhập Kho (Mới)</h3>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>

            <?= $thong_bao ?>

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-success text-white fw-bold">Thông tin Phiếu Nhập</div>
                <div class="card-body">
                    <form method="POST" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Mã phiếu nhập</label>
                            <input type="text" name="ma_phieu" class="form-control" value="PNK<?= rand(100, 999) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Ngày nhập</label>
                            <input type="date" name="ngay_nhap" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nhà cung cấp</label>
                            <input type="text" name="nha_cung_cap" class="form-control" placeholder="VD: Công ty Lương thực Miền Nam" required>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label">Chọn Sản Phẩm Nhập</label>
                            <select name="product_id" class="form-select" required>
                                <option value="">-- Chọn sản phẩm trong kho --</option>
                                <?php while ($p = mysqli_fetch_assoc($products)): ?>
                                    <option value="<?= $p['id'] ?>">
                                        [<?= $p['ma_sp'] ?>] <?= $p['ten_sp'] ?> (Tồn hiện tại: <?= $p['so_luong'] ?> <?= $p['don_vi'] ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Số lượng nhập</label>
                            <input type="number" name="so_luong_nhap" class="form-control" min="1" placeholder="VD: 50" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Đơn giá nhập (VNĐ)</label>
                            <input type="number" name="don_gia" class="form-control" min="0" placeholder="VD: 25000" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Ghi chú tổng</label>
                            <input type="text" name="ghi_chu" class="form-control" placeholder="Ghi chú lô hàng nhập (nếu có)...">
                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" name="confirm_import" class="btn btn-success px-4">✔ Xác nhận Nhập Kho</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header fw-bold">Lịch sử Phiếu Nhập Gần Đây</div>
                <div class="card-body">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Mã phiếu</th>
                                <th>Ngày nhập</th>
                                <th>Nhà cung cấp</th>
                                <th>Sản phẩm nhập</th>
                                <th>Số lượng nhập</th>
                                <th>Tổng tiền</th>
                                <th>Ghi chú</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($h = mysqli_fetch_assoc($history)): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($h['ma_phieu']) ?></strong></td>
                                <td><?= date('d/m/Y', strtotime($h['ngay_nhap'])) ?></td>
                                <td><?= htmlspecialchars($h['nha_cung_cap']) ?></td>
                                <td><?= htmlspecialchars($h['ten_sp'] ?? '---') ?></td>
                                <td class="text-success fw-bold"><?= ($h['so_luong_nhap'] > 0) ? '+' . $h['so_luong_nhap'] : '---' ?></td>
                                <td class="text-success fw-bold"><?= number_format($h['tong_tien']) ?> đ</td>
                                <td><?= htmlspecialchars($h['ghi_chu']) ?></td>
                                <td>
                                    <a href="import.php?delete_id=<?= $h['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa phiếu nhập này?')">🗑️ Xóa</a>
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
</body>
</html>