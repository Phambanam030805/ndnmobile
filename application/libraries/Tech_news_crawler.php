<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Service tự động lấy tin tức điện thoại từ RSS Feeds uy tín
 * (VnExpress Số Hóa, Thanh Niên Công Nghệ, Tuổi Trẻ Nhịp Sống Số)
 * Lọc chính xác các tin liên quan đến Smartphone / Điện thoại / Di động
 */
class Tech_news_crawler {

    protected $CI;

    /** @var array Danh sách nguồn RSS uy tín */
    protected $feeds = [
        'https://vnexpress.net/rss/so-hoa.rss',
        'https://thanhnien.vn/rss/cong-nghe.rss',
        'https://tuoitre.vn/rss/nhip-song-so.rss'
    ];

    /** @var array Bộ từ khóa lọc chủ đề Điện thoại / Smartphone */
    protected $keywords = [
        'iphone', 'apple', 'samsung', 'galaxy', 'xiaomi', 'oppo', 'pixel', 'vivo', 'realme',
        'điện thoại', 'smartphone', 'di động', 'snapdragon', 'ios', 'android', 'flagship',
        'camera phone', 'fold', 'flip', 'redmi', 'pro max', 'ultra'
    ];

    protected $fallbackImg = 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600&auto=format&fit=crop&q=80';

    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->model('frontend/Mnoidung');
        $this->CI->load->library('alias');
    }

    /**
     * Trả về đường dẫn tệp lưu mốc ngày cập nhật tin tức tự động
     */
    protected function get_marker_file() {
        return APPPATH . 'cache/last_news_crawl.txt';
    }

    /**
     * Ghi nhận ngày hôm nay (giờ Việt Nam) là đã hoàn tất đồng bộ RSS
     */
    public function touch_crawl_marker() {
        $tz = new DateTimeZone('Asia/Ho_Chi_Minh');
        $today = (new DateTime('now', $tz))->format('Y-m-d');
        @file_put_contents($this->get_marker_file(), $today, LOCK_EX);
    }

    /**
     * Tự động kiểm tra và cập nhật tin tức 1 lần mỗi ngày khi chưa quét hôm nay
     * Trả về số lượng bài viết mới được thêm
     */
    public function auto_crawl_daily($max_articles = 6) {
        $markerFile = $this->get_marker_file();
        $tz = new DateTimeZone('Asia/Ho_Chi_Minh');
        $today = (new DateTime('now', $tz))->format('Y-m-d');

        if (file_exists($markerFile)) {
            $lastDate = trim((string)@file_get_contents($markerFile));
            if ($lastDate === $today) {
                return 0;
            }
        }

        // Ghi mốc ngày trước khi gọi HTTP để tránh nhiều request đồng thời cào trùng
        $this->touch_crawl_marker();

        return $this->crawl_latest_news($max_articles);
    }

    /**
     * Thu thập tin tức công nghệ cân bằng từ các nguồn RSS
     */
    public function crawl_latest_news($limit = 6) {
        $limit = max(1, (int)$limit);
        $addedCount = 0;

        // Gom sẵn item hợp lệ theo từng nguồn để lấy xen kẽ đồng đều
        $feedBuckets = [];
        foreach ($this->feeds as $feedUrl) {
            $feedBuckets[] = $this->fetch_feed_items($feedUrl);
        }

        $seenAliases = [];
        $hasMore = true;
        while ($addedCount < $limit && $hasMore) {
            $hasMore = false;
            foreach ($feedBuckets as $bucketIdx => &$items) {
                while (!empty($items)) {
                    $hasMore = true;
                    $item = array_shift($items);
                    if ($this->save_rss_item($item, $seenAliases)) {
                        $addedCount++;
                        break; // Chuyển sang nguồn tiếp theo để luân phiên bài viết
                    }
                }
                if ($addedCount >= $limit) {
                    break 2;
                }
            }
            unset($items);
        }

        return $addedCount;
    }

    /**
     * Tải và phân tích XML RSS từ 1 nguồn
     */
    protected function fetch_feed_items($feedUrl) {
        $rssContent = $this->fetch_url($feedUrl);
        if (!$rssContent) {
            return [];
        }

        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($rssContent, 'SimpleXMLElement', LIBXML_NOCDATA);
        libxml_clear_errors();

        if (!$xml || !isset($xml->channel->item)) {
            return [];
        }

        $items = [];
        foreach ($xml->channel->item as $item) {
            $items[] = $item;
        }
        return $items;
    }

    /**
     * Kiểm tra, chuẩn hóa và lưu 1 bản tin RSS vào bảng posts
     */
    protected function save_rss_item($item, array &$seenAliases) {
        $rawTitle = strip_tags(trim((string)$item->title));
        $title = html_entity_decode($rawTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $title = mb_substr(trim(preg_replace('/\s+/u', ' ', $title)), 0, 250, 'UTF-8');
        if ($title === '') {
            return false;
        }

        $rawLink = trim((string)$item->link);
        $link = (filter_var($rawLink, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $rawLink))
            ? mb_substr($rawLink, 0, 255, 'UTF-8')
            : '';

        $descriptionRaw = (string)$item->description;
        if (!$this->is_phone_related($title, $descriptionRaw)) {
            return false;
        }

        $alias = mb_substr($this->CI->alias->str_alias($title), 0, 250, 'UTF-8');
        if ($alias === '' || isset($seenAliases[$alias])) {
            return false;
        }

        // Kiểm tra trùng với tiêu đề sạch, tiêu đề dạng HTML-encoded cũ, alias hoặc URL gốc
        $encodedTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        if (
            $this->CI->Mnoidung->content_exists_by_title_or_alias($title, $alias, $link)
            || ($encodedTitle !== $title && $this->CI->Mnoidung->content_exists_by_title_or_alias($encodedTitle, $alias, $link))
        ) {
            return false;
        }

        $imgUrl     = $this->extract_image($item, $descriptionRaw);
        $cleanIntro = $this->clean_description($descriptionRaw);
        $published  = $this->parse_pub_date((string)$item->pubDate);
        $nowStr     = $this->now_vn();

        $fulltext = '<p class="lead" style="font-size: 16px; line-height: 1.6; font-weight: 500; color: #333;">'
            . htmlspecialchars($cleanIntro, ENT_QUOTES, 'UTF-8') . '</p>';
        if ($imgUrl !== '') {
            $fulltext .= '<p style="text-align: center; margin: 25px 0;"><img src="'
                . htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') . '" alt="'
                . htmlspecialchars($title, ENT_QUOTES, 'UTF-8')
                . '" style="max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);"></p>';
        }
        $sourceUrl = $link !== '' ? $link : '#';
        $fulltext .= '<p style="line-height: 1.8; color: #444;">Bài viết được cập nhật tự động từ hệ thống tin tức công nghệ chính thống. '
            . 'Để xem toàn bộ bài viết gốc chi tiết, bạn đọc có thể truy cập tại: <a href="'
            . htmlspecialchars($sourceUrl, ENT_QUOTES, 'UTF-8')
            . '" target="_blank" rel="nofollow noopener" style="color: #d70018; font-weight: 600; text-decoration: underline;">Xem bài viết gốc trên báo</a>.</p>';

        $postData = [
            'title'       => $title,
            'alias'       => $alias,
            'type'        => 'news',
            'introtext'   => $cleanIntro,
            'fulltext'    => $fulltext,
            'img'         => ($imgUrl !== '') ? $imgUrl : $this->fallbackImg,
            'link'        => $link !== '' ? $link : null,
            'created_at'  => $published,
            'created_by'  => 1,
            'updated_at'  => $nowStr,
            'modified_by' => 1,
            'trash'       => 1,
            'status'      => 1,
        ];

        if ($this->CI->Mnoidung->content_insert($postData)) {
            $seenAliases[$alias] = true;
            return true;
        }
        return false;
    }

    /**
     * Phân tích thời gian đăng tải từ RSS (hỗ trợ cả định dạng có ký tự khoảng trắng đặc biệt như U+202F)
     */
    protected function parse_pub_date($pubDateRaw) {
        $tz = new DateTimeZone('Asia/Ho_Chi_Minh');
        $clean = trim(preg_replace('/\s+/u', ' ', (string)$pubDateRaw));
        if ($clean === '') {
            return $this->now_vn();
        }
        try {
            $dt = new DateTime($clean, $tz);
            $dt->setTimezone($tz);
            return $dt->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            return $this->now_vn();
        }
    }

    protected function now_vn() {
        return (new DateTime('now', new DateTimeZone('Asia/Ho_Chi_Minh')))->format('Y-m-d H:i:s');
    }

    /**
     * Kiểm tra nội dung có đúng chủ đề điện thoại
     */
    protected function is_phone_related($title, $desc) {
        $searchText = mb_strtolower($title . ' ' . $desc, 'UTF-8');
        foreach ($this->keywords as $kw) {
            if (mb_strpos($searchText, $kw) !== false) {
                return true;
            }
        }
        return false;
    }

    /**
     * Tải nội dung web bằng cURL có giới hạn timeout chặt chẽ
     */
    protected function fetch_url($url) {
        if (!function_exists('curl_init')) {
            return @file_get_contents($url);
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 3);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2);
        curl_setopt($ch, CURLOPT_TIMEOUT, 4);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) NDNMobileBot/1.0');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $data = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($httpCode >= 200 && $httpCode < 400 && $data) ? $data : false;
    }

    /**
     * Trích xuất link ảnh từ thẻ <enclosure> hoặc trong thẻ <img> của description
     */
    protected function extract_image($item, $desc) {
        if (isset($item->enclosure) && isset($item->enclosure['url'])) {
            return trim((string)$item->enclosure['url']);
        }

        if (preg_match('/<img[^>]+src=[\'"]([^\'"]+)[\'"]/i', $desc, $matches)) {
            return trim($matches[1]);
        }

        return '';
    }

    /**
     * Dọn dẹp HTML tags lấy text thuần túy làm tóm tắt
     */
    protected function clean_description($desc) {
        $text = preg_replace('/<a[^>]*>(.*?)<\/a>/is', '', $desc);
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text);
        return trim($text);
    }
}
