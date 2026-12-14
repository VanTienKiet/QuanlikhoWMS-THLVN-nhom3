<?php
include 'config.php';

$thong_bao = "";

// Xóa lịch sử phiếu xuất
if (isset($_GET['delete_id'])) {
    $del_id = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM phieu_xuat WHERE id = $del_id");
    header("Location: export.php");
    exit();
}

// Xử lý khi bấm Xác nhận Xuất Kho
if (isset($_POST['confirm_export'])) {
    $ma_phieu = $_POST['ma_phieu'];
    $ngay_xuat = $_POST['ngay_xuat'];
    $khach_hang = $_POST['khach_hang'];
    $product_id = (int)$_POST['product_id'];
    $so_luong_xuat = (int)$_POST['so_luong_xuat'];
    $ghi_chu = $_POST['ghi_chu'];

    $check_sp = mysqli_query($conn, "SELECT ma_sp, ten_sp, so_luong, don_vi FROM products WHERE id = $product_id");
    $sp = mysqli_fetch_assoc($check_sp);

    if (!$sp) {
        $thong_bao = "<div class='alert alert-danger'>❌ Vui lòng chọn sản phẩm hợp lệ!</div>";
    } elseif ($so_luong_xuat > $sp['so_luong']) {
        $thong_bao = "<div class='alert alert-danger'>❌ <b>Không đủ hàng xuất!</b> Sản phẩm <b>{$sp['ten_sp']}</b> chỉ còn tồn <b>{$sp['so_luong']} {$sp['don_vi']}</b>.</div>";
    } else {
        $ten_sp_luu = "[{$sp['ma_sp']}] {$sp['ten_sp']} ({$sp['don_vi']})";
        
        $sql_phieu = "INSERT INTO phieu_xuat (ma_phieu, ngay_xuat, khach_hang, ten_sp, so_luong_xuat, ghi_chu) 
                      VALUES ('$ma_phieu', '$ngay_xuat', '$khach_hang', '$ten_sp_luu', $so_luong_xuat, '$ghi_chu')";
        
        if (mysqli_query($conn, $sql_phieu)) {
            $sql_update = "UPDATE products SET so_luong = so_luong - $so_luong_xuat WHERE id = $product_id";
            mysqli_query($conn, $sql_update);
            $thong_bao = "<div class='alert alert-success'>✅ Xuất kho thành công! Đã trừ <b>$so_luong_xuat {$sp['don_vi']}</b> khỏi tồn kho.</div>";
        } else {
            $thong_bao = "<div class='alert alert-danger'>❌ Lỗi: Mã phiếu xuất có thể đã tồn tại!</div>";
        }
    }
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY ten_sp ASC");
$history = mysqli_query($conn, "SELECT * FROM phieu_xuat ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>WMS - Phiếu Xuất Kho</title>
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
                <li class="nav-item mb-2"><a href="import.php" class="nav-link text-white">📥 Nhập kho</a></li>
                <li class="nav-item mb-2"><a href="export.php" class="nav-link active bg-primary text-white rounded">📤 Xuất kho</a></li>
            </ul>
        </div>

        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Phiếu Xuất Kho (Mới)</h3>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>

            <?= $thong_bao ?>

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-warning text-dark fw-bold">Thông tin Phiếu Xuất</div>
                <div class="card-body">
                    <form method="POST" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Mã phiếu xuất</label>
                            <input type="text" name="ma_phieu" class="form-control" value="PXK<?= rand(100, 999) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Ngày xuất</label>
                            <input type="date" name="ngay_xuat" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Khách hàng / Đơn vị nhận</label>
                            <input type="text" name="khach_hang" class="form-control" placeholder="VD: Đại lý tạp hóa Minh Anh" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Chọn Sản Phẩm Xuất</label>
                            <select name="product_id" class="form-select" required>
                                <option value="">-- Chọn sản phẩm trong kho --</option>
                                <?php while ($p = mysqli_fetch_assoc($products)): ?>
                                    <option value="<?= $p['id'] ?>">
                                        [<?= $p['ma_sp'] ?>] <?= $p['ten_sp'] ?> (Tồn khả dụng: <?= $p['so_luong'] ?> <?= $p['don_vi'] ?> - Vị trí: <?= $p['vi_tri'] ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Số lượng xuất</label>
                            <input type="number" name="so_luong_xuat" class="form-control" min="1" placeholder="VD: 20" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Ghi chú xuất kho</label>
                            <input type="text" name="ghi_chu" class="form-control" placeholder="Ghi chú đơn giao hàng (nếu có)...">
                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" name="confirm_export" class="btn btn-warning px-4 fw-bold">✔ Xác nhận Xuất Kho</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header fw-bold">Lịch sử Phiếu Xuất Gần Đây</div>
                <div class="card-body">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Mã phiếu</th>
                                <th>Ngày xuất</th>
                                <th>Khách hàng</th>
                                <th>Sản phẩm xuất</th>
                                <th>Số lượng xuất</th>
                                <th>Ghi chú</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($h = mysqli_fetch_assoc($history)): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($h['ma_phieu']) ?></strong></td>
                                <td><?= date('d/m/Y', strtotime($h['ngay_xuat'])) ?></td>
                                <td><?= htmlspecialchars($h['khach_hang']) ?></td>
                                <td><?= htmlspecialchars($h['ten_sp'] ?? '---') ?></td>
                                <td class="text-danger fw-bold"><?= ($h['so_luong_xuat'] > 0) ? '-' . $h['so_luong_xuat'] : '---' ?></td>
                                <td><?= htmlspecialchars($h['ghi_chu']) ?></td>
                                <td>
                                    <a href="export.php?delete_id=<?= $h['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa phiếu xuất này?')">🗑️ Xóa</a>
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