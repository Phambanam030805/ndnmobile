# NDN Mobile — Website Thương mại Điện tử Bán Điện thoại Di động

Hệ thống bán lẻ điện thoại di động trực tuyến xây dựng theo kiến trúc **MVC** trên nền tảng **PHP CodeIgniter 3**, cơ sở dữ liệu quan hệ **MySQL / MariaDB** gồm **13 bảng**, tích hợp giỏ hàng AJAX, thanh toán **COD / VietQR** (kèm chuẩn bị thư viện **VNPay API v2.1.0**), **AI Chatbot** tư vấn theo dữ liệu kho, **Gmail SMTP OTP**, phân quyền **RBAC 3 vai trò** và bảng điều khiển kinh doanh (In A4 / Xuất Excel).

---

## Mục lục
- [1. Công nghệ sử dụng](#1-công-nghệ-sử-dụng)
- [2. Chức năng chi tiết](#2-chức-năng-chi-tiết)
  - [2.1. Phân hệ Khách hàng (Frontend)](#21-phân-hệ-khách-hàng-frontend)
  - [2.2. Phân hệ Quản trị (Backend Admin)](#22-phân-hệ-quản-trị-backend-admin)
- [3. Phân quyền người dùng (RBAC) & Vòng đời đơn hàng](#3-phân-quyền-người-dùng-rbac--vòng-đời-đơn-hàng)
- [4. Cơ sở dữ liệu (`db_shop.sql` — 13 bảng)](#4-cơ-sở-dữ-liệu-db_shopsql--13-bảng)
- [5. Cấu trúc thư mục mã nguồn](#5-cấu-trúc-thư-mục-mã-nguồn)
- [6. Định tuyến URL chính (`routes.php`)](#6-định-tuyến-url-chính-routesphp)
- [7. Cơ chế bảo mật & toàn vẹn dữ liệu](#7-cơ-chế-bảo-mật--toàn-vẹn-dữ-liệu)
- [8. Hướng dẫn cài đặt và chạy trên XAMPP](#8-hướng-dẫn-cài-đặt-và-chạy-trên-xampp)
- [9. Trạng thái kiểm thử](#9-trạng-thái-kiểm-thử)

---

## 1. Công nghệ sử dụng

| Thành phần | Công nghệ / Phiên bản |
|---|---|
| **Backend Framework** | PHP 7.4+ / 8.x, CodeIgniter `3.1.10` (`system/core/CodeIgniter.php`) |
| **Web Server** | Apache HTTP Server (`mod_rewrite` qua `.htaccess`) — XAMPP |
| **Cơ sở dữ liệu** | MySQL / MariaDB (`utf8mb4_unicode_ci`, InnoDB) — CSDL `db_shop` |
| **Frontend UI** | HTML5, CSS3, Bootstrap 3 (`3.3.6` / `3.3.7`), AdminLTE (Backend), Font Awesome, Ionicons |
| **JavaScript & Biểu đồ** | jQuery (`2.2.3`), AJAX, Chart.js, CKEditor, CKFinder |
| **Dịch vụ & Tích hợp** | VietQR + Webhook IPN (`X-Secure-Token`), thư viện `Vnpay` (`v2.1.0`), Gmail SMTP SSL (`465`), RSS Crawler (`Tech_news_crawler`) |

---

## 2. Chức năng chi tiết

### 2.1. Phân hệ Khách hàng (Frontend)
- **Trang chủ & Khám phá sản phẩm** (`Trangchu`, `Sanpham`):
  - Hiển thị banner slider, sản phẩm nổi bật/bán chạy, sản phẩm khuyến mãi, tin tức công nghệ.
  - Lọc theo thương hiệu/danh mục (`/san-pham/{alias}`), lọc theo **khoảng giá dựa trên giá bán thực tế** (`CASE WHEN price_sale > 0 THEN price_sale ELSE price END`), sắp xếp theo giá / lượt bán / mới nhất.
  - Chi tiết sản phẩm (`/chi-tiet/{alias}` hoặc `/{alias}`): lựa chọn phiên bản màu sắc & dung lượng qua AJAX (`Sanpham::get_variant_ajax`), kiểm tra tồn kho khả dụng theo thời gian thực.
- **Tìm kiếm, So sánh & Yêu thích** (`Search`, `Sosanh`, `Wishlist`):
  - Tìm kiếm thông minh hỗ trợ từ khóa có dấu và không dấu (`Alias::str_alias`) kèm gợi ý nhanh AJAX (`/search/quick`).
  - So sánh thông số giữa các mẫu điện thoại (`/so-sanh`).
  - Lưu danh sách sản phẩm yêu thích vào bảng `wishlists` khi đã đăng nhập (`/yeu-thich`).
- **Giỏ hàng AJAX & Mã giảm giá** (`Sanpham`, `Giohang`):
  - Thêm/cập nhật/xóa sản phẩm bằng AJAX không tải lại trang; giữ tồn kho dựa trên `stockAvailable = number - number_buy - reserved_qty` (với `reserved_qty = SUM(oi.count)` của các đơn có `status IN (0, 1)` và `trash = 1`).
  - Hỗ trợ áp dụng **01 mã giảm giá (`coupons`)** mỗi đơn (`Giohang::coupon`), tự động kiểm tra trạng thái kích hoạt, mã cá nhân (`customer_id`), hạn sử dụng, lượt dùng còn lại và giá trị đơn tối thiểu (`payment_limit`). Khi gỡ sạch sản phẩm trong giỏ, session `coupon_price` và `id_coupon_price` được xóa đồng bộ.
- **Đặt hàng & Thanh toán** (`Giohang`):
  - Yêu cầu đăng nhập khi truy cập `/info-order` (chuyển hướng `/dang-nhap` nếu chưa đăng nhập).
  - Xử lý đặt hàng bên trong **Database Transaction** với khóa dòng `SELECT ... FOR UPDATE` trên `products` và `coupons` để chống mua vượt tồn kho khi đặt đồng thời.
  - Hỗ trợ **COD** (chuyển trang `/thankyou`) và **chuyển khoản quét mã VietQR** (`/giohang/payment_qr/{orderCode}`, kèm API `vietqr_ipn_webhook` xác thực header `X-Secure-Token`). Thư viện `Vnpay.php` chuẩn `v2.1.0` (`HMAC-SHA512`) sẵn sàng cho tích hợp mở rộng.
  - Tự động gửi email xác nhận đơn hàng qua Gmail SMTP (khi cấu hình SMTP trong Admin/biến môi trường).
- **Tài khoản, Bảo mật & Quên mật khẩu OTP** (`Dangnhap`, `Thongtin`):
  - Đăng ký tài khoản mới (`role = 3`) mã hóa mật khẩu bằng **Bcrypt (`cost = 12`)** và tặng ngay mã giảm giá riêng **`WELCOME-XXXXXXXX`** trị giá `50.000đ` (trong transaction).
  - Kiểm tra tài khoản bị khóa (`status = 0`) sau khi xác thực mật khẩu hợp lệ để hiển thị đúng thông báo khóa mà không làm lộ trạng thái tài khoản khi nhập sai mật khẩu.
  - Khôi phục mật khẩu 3 bước (`/quen-mat-khau` → `/nhap-otp` → `/dat-lai-mat-khau`): sinh **OTP 6 chữ số** lưu trong `password_resets` (hiệu lực `15 phút`, tối đa `5` lần nhập sai) và gửi qua Gmail SMTP SSL cổng `465`.
  - Theo dõi lịch sử đơn hàng, chi tiết đơn hàng (`/account/orders/{id}`), tự hủy đơn khi đang chờ duyệt (`status = 0 → 3`).
- **Trợ lý ảo AI, Tin tức, Đánh giá & Liên hệ** (`Ai_chat`, `Tintuc`, `Lienhe`):
  - **AI Chatbot** (`POST /ai-chat/ask`): phân tích ngữ nghĩa từ khóa tiếng Việt không dấu (hãng máy, tầm giá theo giá bán thực tế, bảo hành, trả góp, vận chuyển) và gợi ý sản phẩm trực tiếp từ CSDL.
  - **Tin tức RSS** (`Trangchu`, `Tintuc`, `Tech_news_crawler`): tự động kiểm tra và thu thập tin tức smartphone **1 lần/ngày** qua `auto_crawl_daily()` (lưu mốc ngày tại `application/cache/last_news_crawl.txt`) cân bằng từ VnExpress, Thanh Niên, Tuổi Trẻ vào `posts` (`type = 'news'`, gồm tiêu đề UTF-8 sạch, đường dẫn gốc `link`, tóm tắt và `created_at` theo thời gian đăng tải RSS `pubDate`).
  - **Đánh giá sản phẩm** (`Sanpham::add_review`): lưu vào bảng `posts` (`type = 'review'`, `status = 0` chờ Admin duyệt), làm sạch dữ liệu chống Stored XSS.
  - **Liên hệ** (`/lien-he`, `POST /lienhe/ajax_send`): gửi thắc mắc lưu vào `posts` (`type = 'contact'`, `status = 0`).

### 2.2. Phân hệ Quản trị (Backend Admin)
- **Bảng điều khiển kinh doanh** (`Dashboard`):
  - Thống kê doanh thu tổng & biểu đồ `12` tháng lọc theo năm (`2020–2030`) bằng Chart.js.
  - Tổng hợp số lượng & tỷ lệ đơn hàng theo `order_status` (`pending`, `shipping`, `success`, `cancelled`), Top 5 sản phẩm bán chạy và danh sách cảnh báo tồn kho thấp (`<= 40` sản phẩm).
  - Hỗ trợ **In báo cáo tài chính A4** và **Xuất báo cáo Excel (UTF-8 BOM)**.
- **Quản lý Sản phẩm, Danh mục, Nhà cung cấp & Nhập kho** (`Product`, `Category`, `Producer`):
  - CRUD sản phẩm kèm album ảnh, màu sắc, dung lượng, giá niêm yết & giá sale; cảnh báo tồn kho ở bảng sản phẩm (`<= 5`: `Còn X`, `<= 0`: `Hết hàng (0)`).
  - Nhập bổ sung tồn kho (`admin/product/import/{id}`) có ghi log vào `stock_logs` (tự nhận diện cột `note` hoặc `ote`).
  - Bảo toàn vị trí sắp xếp `orders = 0` khi tạo danh mục; chặn xóa danh mục còn sản phẩm/danh mục con và chặn xóa sản phẩm đã phát sinh trong `order_items`.
- **Quản lý Đơn hàng** (`Orders`):
  - Tìm kiếm theo mã đơn (hỗ trợ cả dạng có dấu `#`), tên, SĐT và lọc theo 5 trạng thái (`0..4`).
  - Hiển thị đầy đủ địa chỉ theo `locations` (`Tỉnh/Thành`, `Quận/Huyện/Thị xã`).
  - Kho lưu trữ đơn hàng (`is_archive`) và Thùng rác (`trash = 0`).
- **Quản lý Khuyến mãi, Khách hàng, Nhân sự, Đánh giá & Liên hệ**:
  - `Coupon`: tạo/sửa/bật-tắt/xóa mã giảm giá (`code` 5–10 ký tự duy nhất, `payment_limit >= 0`).
  - `Customer`: xem chi tiết tổng chi tiêu/số đơn, khóa/mở khóa tài khoản, chặn xóa khách đã có đơn hàng.
  - `Useradmin`: quản lý tài khoản quản trị (`role IN (1, 2)`), bộ đếm thùng rác đồng bộ cả 2 vai trò, nhân viên `role = 2` chỉ được tự sửa hồ sơ cá nhân.
  - `Reviews`: kiểm duyệt đánh giá sản phẩm từ bảng `posts` (`type = 'review'`).
  - `Contact`: xem chi tiết thư liên hệ (`Chưa xem` / `Đã xem`), gửi email phản hồi trực tiếp qua Gmail SMTP.
  - `Configuration` & `Sliders` & `Content`: cấu hình tiêu đề SEO, mô tả, hotline, phí ship mặc định, thông số SMTP, quản lý slider banner và tin tức công nghệ.
- **Xóa mềm & Thùng rác (Soft Delete / Recycle Bin)**: Hầu hết các bảng nghiệp vụ dùng cờ `trash` (`1`: đang hoạt động, `0`: trong thùng rác) cho phép khôi phục hoặc xóa vĩnh viễn khi đủ điều kiện toàn vẹn.

---

## 3. Phân quyền người dùng (RBAC) & Vòng đời đơn hàng

### Phân quyền 3 vai trò (`users.role`)

| `role` | Vai trò | Phạm vi quyền hạn |
|---|---|---|
| `1` | **Super Admin** | Toàn quyền trên toàn bộ phân hệ quản trị Backend (Dashboard, duyệt/hủy đơn, sản phẩm, nhập kho, danh mục, coupon, nhân sự, cấu hình, xóa vĩnh viễn). |
| `2` | **Nhân viên (`Staff`)** | Đăng nhập được vào `/admin`; xem Dashboard, danh sách/chi tiết đơn hàng, sản phẩm, danh mục, đánh giá và tự cập nhật hồ sơ cá nhân (`/admin/useradmin/update/{id}`). Truy cập các thao tác thay đổi dữ liệu hoặc trang quản trị cấm sẽ bị `_check_super_admin()` chuyển hướng sang trang **HTTP 403** (`/admin/E403/index`). |
| `3` | **Khách hàng (`Customer`)** | Mua sắm Frontend, giỏ hàng, thanh toán, quản lý hồ sơ cá nhân, yêu thích, tự hủy đơn chờ duyệt (`status = 0`). |

> Tài khoản quản trị và khách hàng phải đồng thời thỏa `status = 1` và `trash = 1`. Kiểm tra quyền quản trị được đối soát theo thời gian thực với CSDL trong `Admin_Controller::__construct()` ([MY_Controller.php](application/core/MY_Controller.php)).

### Vòng đời đơn hàng 5 trạng thái (`orders.status = 0..4`)

| Mã `status` | Nhãn hiển thị | Tác động tồn kho (`products`) |
|---|---|---|
| `0` | **Chờ duyệt** | Chưa cộng `number_buy`, nhưng số lượng trong `order_items` được tính vào phần giữ chỗ `reserved_qty` khi kiểm tra tồn khả dụng. Khách hàng có thể tự hủy. |
| `1` | **Đang giao hàng** | Giữ nguyên trạng thái giữ chỗ `reserved_qty`; Admin đã xác nhận xuất giao. |
| `2` | **Đã giao thành công** | Cộng dồn số lượng bán (`number_buy = number_buy + count`) trong transaction; doanh thu được ghi nhận vào Dashboard. |
| `3` | **Khách hàng đã hủy** | Giải phóng giữ chỗ `reserved_qty`. |
| `4` | **Quản trị viên đã hủy** | Giải phóng giữ chỗ (nếu hủy từ `0`/`1`); nếu hủy từ đơn đã giao (`status = 2`), hệ thống tự động trừ lại `number_buy` (`GREATEST(0, number_buy - count)`) trong transaction. |

---

## 4. Cơ sở dữ liệu (`db_shop.sql` — 13 bảng)

| STT | Tên bảng | Số cột | Mô tả vai trò |
|---|---|---|---|
| 1 | `users` | `13` | Tài khoản Quản trị viên (`role=1`), Nhân viên (`role=2`) và Khách hàng (`role=3`). |
| 2 | `categories` | `14` | Danh mục sản phẩm đa cấp (`parentid`, `orders`, `status`, `trash`). |
| 3 | `suppliers` | `8` | Thông tin nhà cung cấp / hãng phân phối chính hãng. |
| 4 | `products` | `24` | Thông tin sản phẩm điện thoại, giá bán, biến thể `color`/`capacity`, `number`, `number_buy`. |
| 5 | `orders` | `17` | Hóa đơn đặt hàng, mã `#orderCode`, phí ship, coupon, địa chỉ, `payment_method`, `status` (`0..4`), `is_archive`. |
| 6 | `order_items` | `7` | Chi tiết sản phẩm, số lượng (`count`), đơn giá, màu sắc & dung lượng theo từng đơn. |
| 7 | `coupons` | `15` | Mã giảm giá, mức giảm, lượt sử dụng, đơn tối thiểu (`payment_limit`), hạn dùng, `customer_id`. |
| 8 | `locations` | `4` | Dữ liệu hành chính Việt Nam (`Tỉnh/Thành`, `Quận/Huyện/Thị xã`). |
| 9 | `stock_logs` | `7` | Nhật ký nhập/biến động kho hàng (`change_amount`, `change_type`, `note`, `updated_by`). |
| 10 | `wishlists` | `4` | Sản phẩm yêu thích theo từng khách hàng (`user_id`, `product_id`). |
| 11 | `password_resets` | `6` | Mã OTP 6 chữ số khôi phục mật khẩu (`token`, `expired_at`, `used`). |
| 12 | `posts` | `19` | Lưu dùng chung cho Tin tức (`type='news'`), Đánh giá sao (`type='review'`), Liên hệ (`type='contact'`) và Slider (`type='slider'`). |
| 13 | `configs` | `9` | Cấu hình website (tiêu đề, mô tả, phí ship, tài khoản & mật khẩu ứng dụng Gmail SMTP, hotline). |

---

## 5. Cấu trúc thư mục mã nguồn

```text
ndnmobile/
├── application/
│   ├── config/
│   │   ├── autoload.php            # Tự động nạp database, form_validation, session và helpers
│   │   ├── config.php              # Tự động nhận diện base_url, UTF-8, CSRF protection, file session
│   │   ├── database.php            # Cấu hình kết nối MySQL/MariaDB (db_shop, utf8mb4_unicode_ci)
│   │   └── routes.php              # Định tuyến SEO URL Frontend & phân hệ Admin
│   ├── controllers/
│   │   ├── admin/                  # 15 Controller quản trị (Category, Configuration, Contact,
│   │   │                           # Content, Coupon, Customer, Dashboard, E403, Orders, Producer,
│   │   │                           # Product, Reviews, Sliders, User, Useradmin)
│   │   ├── Ai_chat.php             # API Chatbot tư vấn sản phẩm thông minh
│   │   ├── Chinhsach.php           # Trang chính sách bảo mật, hướng dẫn thanh toán/đặt hàng/trả góp
│   │   ├── Dangnhap.php            # Đăng ký, đăng nhập, đăng xuất & quên mật khẩu OTP
│   │   ├── Giohang.php             # Giỏ hàng, checkout Transaction, VietQR & Webhook IPN
│   │   ├── Gioithieu.php           # Trang giới thiệu cửa hàng
│   │   ├── Lienhe.php              # Biểu mẫu liên hệ & gửi nhanh AJAX
│   │   ├── Sanpham.php             # Danh mục, bộ lọc giá/hãng, chi tiết biến thể, addcart & đánh giá
│   │   ├── Search.php              # Tìm kiếm thông minh & gợi ý nhanh AJAX
│   │   ├── Sosanh.php              # So sánh sản phẩm
│   │   ├── Thongtin.php            # Hồ sơ cá nhân, đổi mật khẩu & quản lý đơn của khách
│   │   ├── Tintuc.php              # Tin tức công nghệ & đồng bộ RSS
│   │   ├── Trangchu.php            # Trang chủ
│   │   └── Wishlist.php            # Danh sách sản phẩm yêu thích
│   ├── core/MY_Controller.php      # Lớp cơ sở MY_Controller & Admin_Controller (RBAC)
│   ├── helpers/                    # common_helper.php, admin_helper.php
│   ├── language/english/           # Thông báo chuẩn hóa tiếng Việt cho Form Validation
│   ├── libraries/                  # alias.php, phantrang.php, Tech_news_crawler.php, Vnpay.php
│   ├── models/
│   │   ├── backend/                # 12 Model quản trị (Mcauhinh, Mchitietdonhang, Mcustomer,
│   │   │                           # Mdanhmuc, Mdonhang, Mgiamgia, Mlienhe, Mnguoidung,
│   │   │                           # Mnhacungcap, Mnoidung, Mreview, Msanpham)
│   │   └── frontend/               # 13 Model người dùng (bổ sung Mkhachhang, Mquanhuyen,
│   │                               # Mtinhthanh, Mthongtinkhach)
│   └── views/                      # Giao diện Frontend & Backend AdminLTE
├── public/                         # CSS, JS, Fonts, CKEditor, CKFinder, Upload & Images
├── system/                         # Nhân lõi CodeIgniter 3.1.10
├── .htaccess                       # Rewrite URL loại bỏ index.php (RewriteBase /ndnmobile)
├── db_shop.sql                     # Kịch bản SQL cấu trúc 13 bảng và dữ liệu mẫu
└── index.php                       # Front Controller
```

---

## 6. Định tuyến URL chính (`routes.php`)

- **Khách hàng (Frontend)**:
  - `/` , `/trang-chu` — Trang chủ
  - `/san-pham`, `/san-pham/{alias}`, `/khuyen-mai`, `/ban-chay` — Danh sách & lọc sản phẩm
  - `/chi-tiet/{alias}`, `/{alias}` — Chi tiết sản phẩm
  - `/search`, `/search/quick` — Tìm kiếm & gợi ý nhanh AJAX
  - `/gio-hang`, `/info-order` (`/thanh-toan`), `/thankyou`, `/giohang/payment_qr/{orderCode}` — Giỏ hàng & Thanh toán
  - `/dang-nhap`, `/dang-ky`, `/dang-xuat`, `/quen-mat-khau`, `/nhap-otp`, `/dat-lai-mat-khau` — Tài khoản & OTP
  - `/thong-tin-khach-hang`, `/account/orders/{id}`, `/yeu-thich`, `/so-sanh`, `/tin-tuc`, `/lien-he`, `/ai-chat/ask`
- **Quản trị (Backend)**:
  - `/admin`, `/admin/dashboard` — Bảng điều khiển thống kê
  - `/admin/user/login`, `/admin/user/logout` — Đăng nhập / Đăng xuất Admin
  - `/admin/orders`, `/admin/orders/detail/{id}`, `/admin/orders/archive`, `/admin/orders/recyclebin` — Quản lý đơn hàng
  - `/admin/product`, `/admin/product/import/{id}`, `/admin/category`, `/admin/producer` — Sản phẩm, Kho hàng, Danh mục & NCC
  - `/admin/coupon`, `/admin/customer`, `/admin/useradmin`, `/admin/reviews`, `/admin/contact`, `/admin/content`, `/admin/sliders`, `/admin/configuration`
  - `/admin/403` → `admin/E403/index` — Trang chặn quyền `HTTP 403` / fallback không hợp lệ `HTTP 404`

---

## 7. Cơ chế bảo mật & toàn vẹn dữ liệu

- **Chống CSRF**: Bật `$config['csrf_protection'] = TRUE` (`csrf_test_name`), kèm script tự động gắn token cho form POST phía Admin.
- **Mã hóa mật khẩu**: Sử dụng `password_hash(..., PASSWORD_BCRYPT, ['cost' => 12])` kết hợp `password_verify()` và cơ chế tự nâng cấp hash (`verify_and_rehash_password`).
- **Chống SQL Injection**: Toàn bộ truy vấn sử dụng CodeIgniter Query Builder và Prepared Statements (`WHERE id = ?`).
- **Chống XSS**: Lọc đầu vào bằng `$this->input->post(..., TRUE)`, `strip_tags()`, xuất ra view qua `html_escape()` / `htmlspecialchars()`.
- **Toàn vẹn đơn hàng & tồn kho**: Sử dụng Transaction (`trans_start` / `trans_complete` / `trans_rollback`) và `FOR UPDATE` khi đặt hàng, đồng bộ hoàn trả `number_buy` bằng `GREATEST(0, number_buy - count)` khi hủy đơn đã giao.

---

## 8. Hướng dẫn cài đặt và chạy trên XAMPP

1. **Sao chép mã nguồn** vào thư mục web của XAMPP:
   ```text
   C:\xampp\htdocs\ndnmobile\
   ```
   *(Nếu đặt tên thư mục khác `ndnmobile`, cần cập nhật lại `RewriteBase` trong tệp `.htaccess`).*
2. **Khởi động Apache & MySQL** trong XAMPP Control Panel (bảo đảm Apache bật `mod_rewrite`).
3. **Khởi tạo cơ sở dữ liệu**:
   - Mở `http://localhost/phpmyadmin/`
   - Tạo database mới tên **`db_shop`** (Collation: `utf8mb4_unicode_ci`)
   - Chọn tab **Import** và nạp tệp `db_shop.sql` ở thư mục gốc.
4. **Kiểm tra cấu hình**:
   - Kết nối CSDL tại `application/config/database.php` (`hostname = localhost`, `username = root`, `password = ''`, `database = db_shop`).
   - `application/config/config.php` đã tự động nhận diện giao thức & đường dẫn gốc (`$config['base_url']`) và để trống `index_page` để chạy URL chuẩn SEO qua `.htaccess`.
   - Với **Gmail SMTP** (gửi OTP & phản hồi liên hệ) và **VietQR Webhook Secret**: cấu hình thông số SMTP trong **Admin → Cấu hình hệ thống** (`/admin/configuration`) hoặc đặt biến môi trường `SMTP_USER`, `SMTP_PASS`, `VIETQR_WEBHOOK_SECRET`, `CI_ENCRYPTION_KEY`.
5. **Truy cập ứng dụng**:
   - Trang bán hàng (Frontend): `http://localhost/ndnmobile/`
   - Trang quản trị (Backend): `http://localhost/ndnmobile/admin/`

---

## 9. Trạng thái kiểm thử

- **Kiểm tra cú pháp PHP (`php -l`)**: `178/178` tệp PHP trong `index.php` và `application/` không phát sinh lỗi cú pháp.
- **Kiểm tra JavaScript trong View (`node --check`)**: toàn bộ script inline trên trang cấu hình `/admin/configuration/update` và các màn hình chính hoạt động ổn định, không còn lỗi cú pháp.
- **Kiểm thử luồng nghiệp vụ & phân quyền**: kiểm tra đầy đủ route công khai, khách hàng đăng nhập, Staff (`role = 2` trả `HTTP 200` với trang được phép và `HTTP 403` với trang cấm), Super Admin (`role = 1`), đặt đơn COD/VietQR, áp/hủy coupon, đánh giá `posts.type = 'review'`, liên hệ `posts.type = 'contact'` và chu trình trạng thái đơn hàng `0 → 1 → 2 → 4` / `0 → 3`.

