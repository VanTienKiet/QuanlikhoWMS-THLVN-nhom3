<?php
session_start();

// 1. Kết nối tới MySQL Server
$conn = mysqli_connect("localhost", "root", "");
if (!$conn) {
    die("Kết nối MySQL thất bại: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

// 2. Tự động tạo Database 'quanlykho_db' nếu chưa tồn tại
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `quanlykho_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($conn, "quanlykho_db");

// 3. Tự động tạo 4 bảng trống nếu chưa tồn tại
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `fullname` VARCHAR(100) NOT NULL,
    `role` ENUM('admin','staff') DEFAULT 'staff'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `products` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ma_sp` VARCHAR(20) NOT NULL UNIQUE,
    `ten_sp` VARCHAR(150) NOT NULL,
    `don_vi` VARCHAR(30) NOT NULL,
    `so_luong` INT DEFAULT 0,
    `gia_nhap` DECIMAL(12,0) DEFAULT 0,
    `vi_tri` VARCHAR(50) DEFAULT NULL,
    `han_su_dung` DATE DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `phieu_nhap` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ma_phieu` VARCHAR(20) NOT NULL UNIQUE,
    `ngay_nhap` DATE NOT NULL,
    `nha_cung_cap` VARCHAR(100) DEFAULT NULL,
    `ten_sp` VARCHAR(150) DEFAULT NULL,
    `so_luong_nhap` INT DEFAULT 0,
    `tong_tien` DECIMAL(15,0) DEFAULT 0,
    `ghi_chu` TEXT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `phieu_xuat` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ma_phieu` VARCHAR(20) NOT NULL UNIQUE,
    `ngay_xuat` DATE NOT NULL,
    `khach_hang` VARCHAR(100) DEFAULT NULL,
    `ten_sp` VARCHAR(150) DEFAULT NULL,
    `so_luong_xuat` INT DEFAULT 0,
    `ghi_chu` TEXT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

// 4. Tạo sẵn 1 tài khoản admin mặc định nếu bảng users đang trống
$check_user = mysqli_query($conn, "SELECT COUNT(*) AS total FROM `users`");
if (mysqli_fetch_assoc($check_user)['total'] == 0) {
    mysqli_query($conn, "INSERT INTO `users` (`username`, `password`, `fullname`, `role`) VALUES 
        ('admin', '123456', 'Quản trị viên Kho', 'admin')");
}

// 5. Bắt buộc đăng nhập cho mọi trang nghiệp vụ (ngoại trừ login.php và register.php)
$current_page = basename($_SERVER['PHP_SELF']);
if ($current_page != 'login.php' && $current_page != 'register.php' && !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>