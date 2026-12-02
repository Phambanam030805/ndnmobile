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

if ( ! function_exists('safe_html_text')) {
    /**
     * Giải mã HTML entity (nếu có) và thoát ký tự HTML an toàn chống XSS
     */
    function safe_html_text($str) {
        $decoded = html_entity_decode((string)$str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return htmlspecialchars($decoded, ENT_QUOTES, 'UTF-8');
    }
}

if ( ! function_exists('safe_excerpt')) {
    /**
     * Trích xuất đoạn tóm tắt sạch HTML/entity, cắt theo số ký tự UTF-8 và thoát HTML an toàn
     */
    function safe_excerpt($intro, $fulltext = '', $maxChars = 130, $fallback = 'Khám phá chi tiết đánh giá, thông số và những tính năng nổi bật được quan tâm nhất tại NDN Mobile.') {
        $raw = !empty($intro) ? $intro : $fulltext;
        $clean = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string)$raw), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($clean === '') {
            return htmlspecialchars($fallback, ENT_QUOTES, 'UTF-8');
        }
        if (mb_strlen($clean, 'UTF-8') > $maxChars) {
            $clean = mb_substr($clean, 0, $maxChars, 'UTF-8') . '...';
        }
        return htmlspecialchars($clean, ENT_QUOTES, 'UTF-8');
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
            case 4: return '<span class="label label-danger">Quản trị viên đã hủy</span>';
            default: return '<span class="label label-default">Không xác định</span>';
        }
    }
}
