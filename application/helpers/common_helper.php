<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Định dạng tiền tệ VNĐ
 */
if ( ! function_exists('render_price')) {
    function render_price($price) {
        return number_format($price) . ' ₫';
    }
}

/**
 * Rút gọn văn bản (Dùng cho mô tả ngắn sản phẩm hoặc tin tức)
 */
if ( ! function_exists('word_limiter_custom')) {
    function word_limiter_custom($str, $limit = 20) {
        $str = trim(preg_replace('/\s+/u', ' ', strip_tags((string)$str)));
        if ($str === '') {
            return '';
        }
        $words = preg_split('/\s+/u', $str);
        if (count($words) > $limit) {
            return implode(' ', array_slice($words, 0, $limit)) . '...';
        }
        return $str;
    }
}

/**
 * Hiển thị trạng thái đơn hàng bằng Badge màu sắc (Dùng cho Admin)
 */
if ( ! function_exists('render_order_status')) {
    function render_order_status($status) {
        switch ((int)$status) {
            case 0: return '<span class="label label-warning">Đang chờ duyệt</span>';
            case 1: return '<span class="label label-primary">Đang giao hàng</span>';
            case 2: return '<span class="label label-success">Đã giao thành công</span>';
            case 3: return '<span class="label label-danger">Khách hàng đã hủy</span>';
            case 4: return '<span class="label label-danger">Nhân viên đã hủy</span>';
            default: return '<span class="label label-default">Không xác định</span>';
        }
    }
}
