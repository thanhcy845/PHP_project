# LUCID WEAR — Ứng dụng web bán quần áo (PHP + MySQL)

Chào mọi người, đây là đồ án web bán hàng "LUCID WEAR" chuyên thời trang nam và nữ. Trang web xây dựng bằng PHP thuần (kết hợp Bootstrap 5) cùng MySQL. Giao diện tiếng Việt, có giỏ hàng theo session và trang admin quản lý sản phẩm.

## 1) Giới thiệu nhanh

* Mục tiêu: làm một website bán hàng cơ bản, có trang người dùng và trang quản trị.
* Giao diện: dùng Bootstrap 5, tối ưu di động, màu sắc hiện đại.
* CSDL: MySQL (database: fashion_mylishop), kết nối localhost, user root, không mật khẩu.
* Ngôn ngữ: Tiếng Việt.

## 2) Điểm nổi bật về giao diện (UI)

* Login/Register đã làm mới hoàn toàn cho đồng bộ thẩm mỹ
  - Thẻ card hiện đại, nền gradient, animation nhẹ
  - Form rõ ràng, có trạng thái lỗi/thành công bằng alert Bootstrap
  - Tối ưu responsive, trạng thái focus, hover
* Header hiển thị thông tin người dùng khi đã đăng nhập
  - Nút chuyển sang tông xanh (btn-outline-success)
  - Dropdown chào user, có liên kết hồ sơ/đơn hàng/đăng xuất
* Tổng thể giữ phong cách đồng nhất với thương hiệu LUCID WEAR

## 3) Chức năng đã hoàn thiện

* Tài khoản
  - Đăng ký, đăng nhập (UI/UX tốt hơn, có thông báo lỗi/thành công)
* Sản phẩm
  - Danh mục: Nam, Nữ, Sản phẩm mới
  - Trang chi tiết sản phẩm `detail.php`
* Giỏ hàng
  - Lưu bằng session, thêm/xóa/cập nhật số lượng
* Đặt hàng
  - Trang thanh toán `checkout.php`
  - Quản lý đơn đã đặt phía người dùng `donhangdadat.php`
* Quản trị
  - Khu vực admin với bower components
  - Chỉnh sửa sản phẩm `admin/product-edit.php`
  - Xem/duyệt đơn hàng `orders.php`
* Giao diện
  - Bootstrap 5, tiếng Việt, màu sắc thống nhất
  - CSS riêng `css/style.css`


## 4) Chức năng còn thiếu/đang phát triển

* Xác thực email/đổi mật khẩu/quên mật khẩu
* Tích hợp thanh toán online (hiện tại theo hướng COD)
* Bộ lọc nâng cao, tìm kiếm toàn site, phân trang tối ưu
* Đánh giá/bình luận sản phẩm, wishlist
* Quản lý kho (tồn, biến thể size/màu), upload ảnh kèm kiểm tra định dạng/kích thước
* Kiểm thử (unit/integration) và log chi tiết
* Bảo mật
  - Chống SQL Injection triệt để bằng prepared statements ở mọi truy vấn
  - CSRF token cho form quan trọng
  - Xử lý XSS, harden session, phân quyền rõ ràng trong admin

## 5) Hướng dẫn chạy nhanh (local)

* Yêu cầu
  - PHP 7.x/8.x, MySQL, trình chủ XAMPP/WAMP
* Bước thực hiện
  - Import database: fashion_mylishop (file .sql nếu có, hoặc tự tạo theo cấu trúc đang dùng)
  - Cấu hình kết nối DB: localhost, root, không mật khẩu (có thể chỉnh trong file kết nối của dự án)
  - Mở dự án qua localhost, truy cập trang chủ và trang admin

+ Gợi ý: nếu muốn đổi mật khẩu DB, nhớ cập nhật file cấu hình tương ứng.

## 6) Cấu trúc thư mục (chính)

* `index.php` (trang chủ, nếu có trong dự án)
* `detail.php` (chi tiết sản phẩm)
* `checkout.php` (thanh toán)
* `donhangdadat.php` (đơn hàng đã đặt)
* `orders.php` (quản lý đơn hàng phía admin hoặc giao diện liên quan)
* `admin/`
  - `product-edit.php` (sửa sản phẩm)
* `css/`
  - `style.css` (tùy biến giao diện)
* `header.php`, `login.php`, `register.php` (giao diện tài khoản và điều hướng)


## 7) Tài khoản mẫu (nếu cần demo)

* User: tạo nhanh qua trang đăng ký `register.php`
* Admin: có thể seed sẵn trong DB hoặc chỉnh trực tiếp trên bảng users/roles (tùy cấu trúc hiện tại)

## ) Kế hoạch phát triển ngắn hạn

* Hoàn thiện chuẩn hóa truy vấn (prepared statements toàn bộ)
* Thêm CSRF token cho form thanh toán/đăng nhập/đăng ký
* Tích hợp thanh toán VNPay/MoMo sandbox
* Tìm kiếm, lọc, phân trang danh sách sản phẩm
* Tối ưu admin: sản phẩm + upload ảnh an toàn