# Hệ Thống Quản Lý Kho Hàng Hóa (WMS KHO)

Ứng dụng web quản lý kho hàng hóa được xây dựng bằng **PHP 8.x**, **MySQL** và **Bootstrap 5.3**, hỗ trợ tự động khởi tạo cơ sở dữ liệu ngay lần chạy đầu tiên mà không cần thao tác import SQL thủ công.

---

## Tính năng chính

* **Khởi tạo CSDL tự động (`config.php`):** Tự động tạo database `quanlykho_db`, khởi tạo đầy đủ 4 bảng dữ liệu và tài khoản quản trị mặc định ngay trong lần truy cập đầu tiên.
* **Quản lý tài khoản & Bảo mật phiên (`register.php`, `login.php`, `logout.php`):** Hỗ trợ đăng ký tài khoản nhân viên thủ kho mới, đăng nhập xác thực bảo vệ truy cập bằng Session và đăng xuất an toàn.
* **Tổng quan Dashboard (`index.php`):** Thống kê theo thời gian thực tổng số lượng hàng tồn, tổng giao dịch nhập/xuất và cảnh báo danh sách các mặt hàng sắp hết / hết hàng.
* **Quản lý Sản phẩm (`products.php`):** Thêm mới mặt hàng (mã SP, tên SP, đơn vị tính, giá nhập, vị trí kệ, hạn sử dụng), tự động gắn nhãn màu trạng thái tồn kho và tìm kiếm nhanh tức thời bằng JavaScript.
* **Quản lý Nhập kho (`import.php`):** Lập phiếu nhập hàng từ nhà cung cấp, tự động tính tổng thành tiền, lưu vết lịch sử nhập và cộng dồn tồn kho tự động.
* **Quản lý Xuất kho (`export.php`):** Lập phiếu xuất giao khách hàng, kiểm tra ràng buộc chống xuất vượt tồn kho thực tế và tự động khấu trừ tồn kho.

---

## Công nghệ sử dụng

* **Backend:** PHP 8.x (MySQLi)
* **Database:** MySQL / MariaDB
* **Frontend:** HTML5, CSS3, Bootstrap 5.3, JavaScript (DOM Manipulation)
* **Môi trường chạy cục bộ:** XAMPP (Apache + MySQL)

---

## Hướng dẫn cài đặt và chạy nhanh

1. **Tải mã nguồn:** Tải toàn bộ dự án về máy và đặt vào thư mục `htdocs` của XAMPP theo đường dẫn:
    C:\xampp\htdocs\quanlykho

Khởi động máy chủ: Mở XAMPP Control Panel, bấm Start cho cả hai dịch vụ Apache và MySQL.

Truy cập ứng dụng: Mở trình duyệt và truy cập địa chỉ:
http://localhost/quanlykho/login.php

(Hệ thống sẽ tự động tạo cơ sở dữ liệu quanlykho_db và các bảng liên quan ngay khi mở trang).

🔑 Tài khoản đăng nhập mặc định

Tên đăng nhập: admin

Mật khẩu: 123456

(Ngoài ra, người dùng có thể bấm "Đăng ký ngay" tại màn hình đăng nhập để tự tạo tài khoản mới).
## 📁 Cấu trúc thư mục (`quanlykho/`)

| Tên tệp | Chức năng đảm nhiệm |
| :--- | :--- |
| `config.php` | Tự động khởi tạo CSDL, kết nối MySQL, khởi tạo Session & bảo vệ truy cập |
| `register.php` | Giao diện và logic xử lý đăng ký tài khoản nhân viên kho mới |
| `login.php` | Giao diện và logic xác thực đăng nhập người dùng |
| `logout.php` | Hủy phiên làm việc (Session) khi người dùng đăng xuất |
| `index.php` | Trang chủ Dashboard thống kê tổng hợp và cảnh báo tồn kho |
| `products.php` | Quản lý danh mục sản phẩm (Thêm, tìm kiếm nhanh, phân loại trạng thái, xóa) |
| `import.php` | Lập phiếu nhập kho, tự động cộng dồn tồn kho & lưu lịch sử nhập |
| `export.php` | Lập phiếu xuất kho, kiểm tra ràng buộc chống âm kho & lưu lịch sử xuất |
| `README.md` | Tài liệu hướng dẫn cài đặt và giới thiệu dự án |

---
