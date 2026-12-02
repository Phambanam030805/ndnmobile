<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'trangchu/index';
$route['trang-chu/(:num)'] = 'trangchu/index/$1';
$route['trang-chu'] = 'trangchu/index';

// --- ROUTE SẢN PHẨM ---
$route['khuyen-mai/(:num)'] = 'sanpham/sale/$1';
$route['khuyen-mai'] = 'sanpham/sale';
$route['ban-chay/(:num)'] = 'sanpham/hot/$1';
$route['ban-chay'] = 'sanpham/hot';
$route['san-pham/(:num)'] = 'sanpham/index/$1';
$route['san-pham/(:any)/(:num)'] = 'sanpham/category/$1/$2';
$route['san-pham/(:any)'] = 'sanpham/category/$1';
$route['san-pham'] = 'sanpham/index';
$route['chi-tiet/(:any)'] = 'sanpham/detail/$1';

// --- ROUTE TIN TỨC ---
$route['tin-tuc/sync'] = 'tintuc/sync_news';
$route['tin-tuc/(:num)'] = 'tintuc/index/$1';
$route['tin-tuc/(:any)'] = 'tintuc/detail/$1';
$route['tin-tuc'] = 'tintuc/index';

// --- ROUTE TÌM KIẾM ---
$route['search/quick'] = 'search/quick';
$route['search/(:any)/(:num)'] = 'search/index';
$route['search/(:any)'] = 'search/index';
$route['search'] = 'search';

$route['lien-he'] = 'lienhe/index';
$route['lienhe/ajax_send'] = 'lienhe/ajax_send';
$route['dang-nhap'] = 'dangnhap/dangnhap';
$route['dang-ky'] = 'dangnhap/dangky';
$route['dang-xuat'] = 'dangnhap/dangxuat';
// --- QUÊN MẬT KHẨU (3 bước: gửi OTP → nhập OTP → mật khẩu mới) ---
$route['quen-mat-khau'] = 'dangnhap/quen_mat_khau';
$route['nhap-otp'] = 'dangnhap/nhap_otp';
$route['dat-lai-mat-khau'] = 'dangnhap/dat_lai_mat_khau';
// --- WISHLIST ---
$route['yeu-thich'] = 'wishlist/index';
$route['yeu-thich/them/(:num)'] = 'wishlist/toggle/$1';
$route['yeu-thich/xoa/(:num)'] = 'wishlist/remove/$1';
$route['yeu-thich/check/(:num)'] = 'wishlist/check/$1';
// --- SO SÁNH SẢN PHẨM ---
$route['so-sanh'] = 'sosanh/index';
$route['so-sanh/them/(:num)'] = 'sosanh/add/$1';
$route['so-sanh/xoa/(:num)'] = 'sosanh/remove/$1';
$route['so-sanh/xoa-tat-ca'] = 'sosanh/clear';
$route['gio-hang'] = 'giohang/index';
$route['giohang/remove/(:any)'] = 'giohang/remove/$1';
$route['gio-hang/remove/(:any)'] = 'giohang/remove/$1';
$route['giohang/remove'] = 'giohang/remove';
$route['gio-hang/remove'] = 'giohang/remove';
$route['checkout'] = 'giohang/info_order';
$route['thanh-toan'] = 'giohang/info_order';
$route['info-order'] = 'giohang/info_order';
$route['tra-gop'] = 'chinhsach/huong_dan_tra_gop';
$route['huong-dan-tra-gop'] = 'chinhsach/huong_dan_tra_gop';
$route['thankyou'] = 'giohang/thankyou';
$route['giohang/payment_qr/(:any)'] = 'giohang/payment_qr/$1';
$route['giohang/confirm_payment/(:any)'] = 'giohang/confirm_payment/$1';
$route['thong-tin-khach-hang'] = 'thongtin/index';
$route['gioi-thieu'] = 'gioithieu/index';

// --- CHÍNH SÁCH VÀ HƯỚNG DẪN (FOOTER) ---
$route['huong-dan-thanh-toan'] = 'chinhsach/huong_dan_thanh_toan';
$route['huong-dan-dat-hang'] = 'chinhsach/huong_dan_dat_hang';
$route['dieu-khoan-dich-vu'] = 'chinhsach/dieu_khoan_dich_vu';
$route['chinh-sach-bao-mat'] = 'chinhsach/chinh_sach_bao_mat';
$route['ai-chat/ask'] = 'ai_chat/ask';


// --- TÀI KHOẢN ---
$route['account/orders/(:num)'] = 'thongtin/order/$1';
$route['account/orders/update/(:num)'] = 'thongtin/update/$1';
$route['reset_password'] = 'thongtin/reset_password';

// --- ADMIN DASHBOARD ---
$route['admin'] = 'admin/dashboard';
$route['admin/dashboard'] = 'admin/dashboard';

// --- TÀI KHOẢN ADMIN ---
$route['admin/user/login'] = 'admin/user/login';
$route['admin/user/logout'] = 'admin/user/logout';
$route['admin/user/logout.html'] = 'admin/user/logout';

// --- QUẢN LÝ COUPON ---
$route['admin/coupon'] ='admin/coupon';
$route['admin/coupon/(:num)'] ='admin/coupon/index/$1';
$route['admin/coupon/insert'] ='admin/coupon/insert';
$route['admin/coupon/update/(:num)'] ='admin/coupon/update/$1';
$route['admin/coupon/status/(:num)'] ='admin/coupon/status/$1';
$route['admin/coupon/recyclebin'] ='admin/coupon/recyclebin';
$route['admin/coupon/recyclebin/(:num)'] ='admin/coupon/recyclebin/$1';
$route['admin/coupon/trash/(:num)'] ='admin/coupon/trash/$1';
$route['admin/coupon/delete/(:num)'] ='admin/coupon/delete/$1';
$route['admin/coupon/restore/(:num)'] ='admin/coupon/restore/$1';

// --- QUẢN LÝ SẢN PHẨM ---
$route['admin/product'] ='admin/product';
$route['admin/product/(:num)'] ='admin/product/index/$1';
$route['admin/product/insert'] ='admin/product/insert';
$route['admin/product/status/(:num)'] ='admin/product/status/$1';
$route['admin/product/update/(:num)'] ='admin/product/update/$1';
$route['admin/product/import/(:num)'] ='admin/product/import/$1';
$route['admin/product/recyclebin'] ='admin/product/recyclebin';
$route['admin/product/recyclebin/(:num)'] ='admin/product/recyclebin/$1';
$route['admin/product/trash/(:num)'] ='admin/product/trash/$1';
$route['admin/product/restore/(:num)'] ='admin/product/restore/$1';
$route['admin/product/delete/(:num)'] ='admin/product/delete/$1';

// --- QUẢN LÝ NHÀ SẢN XUẤT ---
$route['admin/producer'] ='admin/producer';
$route['admin/producer/(:num)'] ='admin/producer/index/$1';
$route['admin/producer/insert'] ='admin/producer/insert';
$route['admin/producer/status/(:num)'] ='admin/producer/status/$1';
$route['admin/producer/update/(:num)'] ='admin/producer/update/$1';
$route['admin/producer/recyclebin'] ='admin/producer/recyclebin';
$route['admin/producer/recyclebin/(:num)'] ='admin/producer/recyclebin/$1';
$route['admin/producer/trash/(:num)'] ='admin/producer/trash/$1';
$route['admin/producer/restore/(:num)'] ='admin/producer/restore/$1';
$route['admin/producer/delete/(:num)'] ='admin/producer/delete/$1';

// --- QUẢN LÝ DANH MỤC ---
$route['admin/category'] ='admin/category';
$route['admin/category/(:num)'] ='admin/category/index/$1';
$route['admin/category/insert'] ='admin/category/insert';
$route['admin/category/update/(:num)'] ='admin/category/update/$1';
$route['admin/category/status/(:num)'] ='admin/category/status/$1';
$route['admin/category/recyclebin'] ='admin/category/recyclebin';
$route['admin/category/recyclebin/(:num)'] ='admin/category/recyclebin/$1';
$route['admin/category/trash/(:num)'] ='admin/category/trash/$1';
$route['admin/category/delete/(:num)'] ='admin/category/delete/$1';
$route['admin/category/restore/(:num)'] ='admin/category/restore/$1';

// --- QUẢN LÝ BÀI VIẾT ---
$route['admin/content'] ='admin/content';
$route['admin/content/(:num)'] ='admin/content/index/$1';
$route['admin/content/sync_news'] ='admin/content/sync_news';
$route['admin/content/update/(:num)'] ='admin/content/update/$1';
$route['admin/content/status/(:num)'] ='admin/content/status/$1';
$route['admin/content/insert'] ='admin/content/insert';
$route['admin/content/recyclebin'] ='admin/content/recyclebin';
$route['admin/content/recyclebin/(:num)'] ='admin/content/recyclebin/$1';
$route['admin/content/trash/(:num)'] ='admin/content/trash/$1';
$route['admin/content/delete/(:num)'] ='admin/content/delete/$1';
$route['admin/content/restore/(:num)'] ='admin/content/restore/$1';

// --- QUẢN LÝ SLIDERS ---
$route['admin/sliders'] ='admin/sliders';
$route['admin/sliders/(:num)'] ='admin/sliders/index/$1';
$route['admin/sliders/insert'] ='admin/sliders/insert';
$route['admin/sliders/update/(:num)'] ='admin/sliders/update/$1';
$route['admin/sliders/status/(:num)'] ='admin/sliders/status/$1';
$route['admin/sliders/recyclebin'] ='admin/sliders/recyclebin';
$route['admin/sliders/recyclebin/(:num)'] ='admin/sliders/recyclebin/$1';
$route['admin/sliders/trash/(:num)'] ='admin/sliders/trash/$1';
$route['admin/sliders/delete/(:num)'] ='admin/sliders/delete/$1';
$route['admin/sliders/restore/(:num)'] ='admin/sliders/restore/$1';

// --- QUẢN LÝ KHÁCH HÀNG ---
$route['admin/customer'] ='admin/customer';
$route['admin/customer/(:num)'] ='admin/customer/index/$1';
$route['admin/customer/detail/(:num)'] = 'admin/customer/detail/$1';
$route['admin/customer/status/(:num)'] = 'admin/customer/status/$1';
$route['admin/customer/update/(:num)'] ='admin/customer/update/$1';
$route['admin/customer/recyclebin'] ='admin/customer/recyclebin';
$route['admin/customer/recyclebin/(:num)'] ='admin/customer/recyclebin/$1';
$route['admin/customer/trash/(:num)'] ='admin/customer/trash/$1';
$route['admin/customer/delete/(:num)'] ='admin/customer/delete/$1';
$route['admin/customer/restore/(:num)'] ='admin/customer/restore/$1';

// --- QUẢN LÝ ĐƠN HÀNG ---
$route['admin/orders'] ='admin/orders';
$route['admin/orders/(:num)'] ='admin/orders/index/$1';
$route['admin/orders/archive'] ='admin/orders/archive';
$route['admin/orders/archive/(:num)'] ='admin/orders/archive/$1';
$route['admin/orders/do_archive/(:num)'] ='admin/orders/do_archive/$1';
$route['admin/orders/unarchive/(:num)'] ='admin/orders/unarchive/$1';
$route['admin/orders/status/(:num)'] ='admin/orders/status/$1';
$route['admin/orders/cancelorder/(:num)'] ='admin/orders/cancelorder/$1';
$route['admin/orders/detail/(:num)'] ='admin/orders/detail/$1';
$route['admin/orders/trash/(:num)'] ='admin/orders/trash/$1';
$route['admin/orders/restore/(:num)'] ='admin/orders/restore/$1';
$route['admin/orders/recyclebin'] ='admin/orders/recyclebin';
$route['admin/orders/recyclebin/(:num)'] ='admin/orders/recyclebin/$1';

// --- QUẢN LÝ TÀI KHOẢN QUẢN TRỊ ---
$route['admin/useradmin']='admin/useradmin/index';
$route['admin/useradmin/(:num)'] ='admin/useradmin/index/$1';
$route['admin/useradmin/insert']='admin/useradmin/insert';
$route['admin/useradmin/update/(:num)']='admin/useradmin/update/$1';
$route['admin/useradmin/status/(:num)']='admin/useradmin/status/$1';
$route['admin/useradmin/recyclebin']='admin/useradmin/recyclebin';
$route['admin/useradmin/recyclebin/(:num)']='admin/useradmin/recyclebin/$1';
$route['admin/useradmin/trash/(:num)']='admin/useradmin/trash/$1';
$route['admin/useradmin/restore/(:num)']='admin/useradmin/restore/$1';
$route['admin/useradmin/delete/(:num)']='admin/useradmin/delete/$1';

// --- QUẢN LÝ LIÊN HỆ ---
$route['admin/contact'] ='admin/contact/index';
$route['admin/contact/detail/(:num)'] ='admin/contact/detail/$1';
$route['admin/contact/status/(:num)'] = 'admin/contact/status/$1';
$route['admin/contact/send_reply/(:num)'] = 'admin/contact/send_reply/$1';
$route['admin/contact/(:num)'] ='admin/contact/index/$1';
$route['admin/contact/recyclebin'] ='admin/contact/recyclebin';
$route['admin/contact/recyclebin/(:num)'] ='admin/contact/recyclebin/$1';
$route['admin/contact/trash/(:num)'] ='admin/contact/trash/$1';
$route['admin/contact/restore/(:num)'] ='admin/contact/restore/$1';
$route['admin/contact/delete/(:num)'] ='admin/contact/delete/$1';

// --- QUẢN LÝ CẤU HÌNH ---
$route['admin/configuration'] ='admin/configuration/update';
$route['admin/configuration/update'] ='admin/configuration/update';
$route['admin/configuration/update/(:num)'] ='admin/configuration/update/$1';

// --- QUẢN LÝ ĐÁNH GIÁ ---
$route['admin/reviews'] ='admin/reviews';
$route['admin/reviews/(:num)'] ='admin/reviews/index/$1';
$route['admin/reviews/status/(:num)'] ='admin/reviews/status/$1';
$route['admin/reviews/recyclebin'] ='admin/reviews/recyclebin';
$route['admin/reviews/recyclebin/(:num)'] ='admin/reviews/recyclebin/$1';
$route['admin/reviews/trash/(:num)'] ='admin/reviews/trash/$1';
$route['admin/reviews/restore/(:num)'] ='admin/reviews/restore/$1';
$route['admin/reviews/delete/(:num)'] ='admin/reviews/delete/$1';

// --- LỖI VÀ MẶC ĐỊNH ---
$route['admin/(:any)']='admin/E403/index';
$route['admin/403']='admin/E403/index';
$route['404_override'] = '';

$route['translate_uri_dashes'] = FALSE;

// Chi tiết sản phẩm (Đặt cuối cùng để không tranh chấp với các trang khác)
$route['(:any)'] = 'sanpham/detail/$1';
