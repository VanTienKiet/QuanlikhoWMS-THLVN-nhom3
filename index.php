<?php
include 'config.php';

// 1. Tổng số lượng hàng tồn
$res_ton = mysqli_query($conn, "SELECT SUM(so_luong) AS tong_ton FROM products");
$tong_ton = mysqli_fetch_assoc($res_ton)['tong_ton'] ?? 0;

// 2. Tổng giao dịch nhập và xuất
$so_nhap = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM phieu_nhap"))['c'] ?? 0;
$so_xuat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM phieu_xuat"))['c'] ?? 0;
$tong_giao_dich = $so_nhap + $so_xuat;

// 3. Sản phẩm cảnh báo tồn kho (<= 10)
$res_canh_bao = mysqli_query($conn, "SELECT * FROM products WHERE so_luong <= 10 ORDER BY so_luong ASC");
$so_canh_bao = mysqli_num_rows($res_canh_bao);

// 4. Phiếu nhập kho gần đây
$res_nhap_gan_day = mysqli_query($conn, "SELECT * FROM phieu_nhap ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>WMS - Dashboard Tổng Quan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid">
    <div class="row min-vh-100">
        <!-- Sidebar -->
        <div class="col-md-2 bg-dark text-white p-3">
            <h4 class="text-center border-bottom pb-3">📦 WMS KHO</h4>
            <ul class="nav flex-column mt-3">
                <li class="nav-item mb-2"><a href="index.php" class="nav-link active bg-primary text-white rounded">🏠 Tổng quan</a></li>
                <li class="nav-item mb-2"><a href="products.php" class="nav-link text-white">📋 Sản phẩm</a></li>
                <li class="nav-item mb-2"><a href="import.php" class="nav-link text-white">📥 Nhập kho</a></li>
                <li class="nav-item mb-2"><a href="export.php" class="nav-link text-white">📤 Xuất kho</a></li>
            </ul>
        </div>

        <!-- Nội dung chính -->
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>WMS Dashboard</h3>
                <div>
                    <span class="me-3 text-muted small">Xin chào, <strong><?= htmlspecialchars($_SESSION['fullname'] ?? 'Admin') ?></strong></span>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                </div>
            </div>

            <!-- 3 Thẻ chỉ số -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-primary shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted">Tổng số lượng hàng tồn:</h6>
                            <h2 class="text-primary fw-bold"><?= number_format($tong_ton) ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-success shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted">Tổng giao dịch (Nhập / Xuất):</h6>
                            <h2 class="text-success fw-bold"><?= $tong_giao_dich ?> <span class="fs-6 text-dark fw-normal">(<?= $so_nhap ?> nhập / <?= $so_xuat ?> xuất)</span></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-danger bg-danger bg-opacity-10 shadow-sm">
                        <div class="card-body">
                            <h6 class="text-danger fw-bold">⚠️ Cảnh báo Tồn kho (&le; 10):</h6>
                            <h2 class="text-danger fw-bold"><?= $so_canh_bao ?> SP</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2 Bảng chi tiết -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-danger text-white fw-bold">Danh sách Sản phẩm Sắp hết / Hết hàng</div>
                        <div class="card-body">
                            <table class="table table-bordered table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Mã SP</th>
                                        <th>Tên sản phẩm</th>
                                        <th>Tồn kho</th>
                                        <th>Vị trí</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($so_canh_bao > 0): ?>
                                        <?php while ($cb = mysqli_fetch_assoc($res_canh_bao)): ?>
                                        <tr>
                                            <td><strong><?= htmlspecialchars($cb['ma_sp']) ?></strong></td>
                                            <td><?= htmlspecialchars($cb['ten_sp']) ?></td>
                                            <td class="text-danger fw-bold"><?= $cb['so_luong'] ?> <?= htmlspecialchars($cb['don_vi']) ?></td>
                                            <td><?= htmlspecialchars($cb['vi_tri']) ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="4" class="text-center text-muted">Không có sản phẩm nào sắp hết hàng</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-dark text-white fw-bold">Phiếu Nhập Kho Gần Đây</div>
                        <div class="card-body">
                            <table class="table table-bordered table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Mã phiếu</th>
                                        <th>Ngày</th>
                                        <th>Nhà cung cấp</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($n = mysqli_fetch_assoc($res_nhap_gan_day)): ?>
                                    <tr>
                                        <td><span class="badge bg-success"><?= htmlspecialchars($n['ma_phieu']) ?></span></td>
                                        <td><?= date('d/m/Y', strtotime($n['ngay_nhap'])) ?></td>
                                        <td><?= htmlspecialchars($n['nha_cung_cap']) ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>