<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Msanpham extends CI_Model {
    
    protected $table = 'products';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Hàm bổ trợ (Helper) áp dụng điều kiện lọc mặc định: Đang bán và Không trong thùng rác
     */
    private function _apply_default_filters()
    {
        $this->db->where($this->table . '.status', 1);
        $this->db->where($this->table . '.trash', 1);
    }

    /**
     * Biểu thức SQL tính giá bán thực tế đang hiển thị cho khách hàng
     */
    private function _effective_price_expr()
    {
        return 'CASE WHEN ' . $this->table . '.price_sale > 0 THEN ' . $this->table . '.price_sale ELSE ' . $this->table . '.price END';
    }

    /**
     * Hàm bổ trợ lọc theo giá (ép kiểu an toàn)
     */
    private function _apply_price_filter($min = null, $max = null)
    {
        $effective_price = $this->_effective_price_expr();
        if ($min !== null && $min !== '' && is_numeric($min)) {
            $this->db->where($effective_price . ' >= ' . (int)$min, null, false);
        }
        if ($max !== null && $max !== '' && is_numeric($max)) {
            $this->db->where($effective_price . ' <= ' . (int)$max, null, false);
        }
    }

    /**
     * Hàm bổ trợ sắp xếp an toàn theo whitelist (Chống SQL Injection)
     */
    private function _apply_sort($f = 'created_at', $od = 'desc')
    {
        $allowed_fields = ['id', 'created_at', 'price', 'price_sale', 'number_buy', 'name'];
        $allowed_dirs   = ['asc', 'desc'];

        $safe_field = in_array($f, $allowed_fields, true) ? $f : 'created_at';
        $safe_dir   = in_array(strtolower((string)$od), $allowed_dirs, true) ? strtolower((string)$od) : 'desc';

        if ($safe_field === 'price') {
            $this->db->order_by($this->_effective_price_expr(), $safe_dir, false);
        } else {
            $this->db->order_by($this->table . '.' . $safe_field, $safe_dir);
        }

        if ($safe_field !== 'id') {
            $this->db->order_by($this->table . '.id', 'desc');
        }
    }

    /**
     * Lấy sản phẩm cho trang chủ theo danh sách danh mục
     */
    public function product_home_limit($listcat, $limit)
    {
        if(empty($listcat)) return array();

        $this->_apply_default_filters();
        $this->db->where_in('catid', $listcat);
        $this->db->order_by('id', 'asc');
        $this->db->limit($limit);
        return $this->db->get($this->table)->result_array();
    }

    /**
     * Danh sách tất cả sản phẩm (Có phân trang và sắp xếp)
     */
    public function product_sanpham($limit, $first, $f, $od, $price_min = null, $price_max = null)
    {       
        $this->_apply_default_filters();
        $this->_apply_price_filter($price_min, $price_max);
        $this->_apply_sort($f, $od);
        return $this->db->get($this->table, $limit, $first)->result_array();
    }

    /**
     * Đếm tổng số sản phẩm đang bán (có lọc giá)
     */
    public function product_sanpham_count($price_min = null, $price_max = null)
    {
        $this->_apply_default_filters();
        $this->_apply_price_filter($price_min, $price_max);
        return $this->db->count_all_results($this->table);
    }

    /**
     * Danh sách sản phẩm theo danh mục (Có phân trang)
     */
    public function product_list_cat_limit($listcat, $limit, $first, $f, $od, $price_min = null, $price_max = null)
    {
        $this->_apply_default_filters();
        $this->_apply_price_filter($price_min, $price_max);
        if(!empty($listcat)){
            $this->db->where_in('catid', $listcat);
        }
        $this->_apply_sort($f, $od);
        return $this->db->get($this->table, $limit, $first)->result_array();
    }

    /**
     * Đếm sản phẩm theo danh mục (có lọc giá)
     */
    public function product_chude_count($listcat, $price_min = null, $price_max = null)
    {
        $this->_apply_default_filters();
        $this->_apply_price_filter($price_min, $price_max);
        if(!empty($listcat)){
            $this->db->where_in('catid', $listcat);
        }
        return $this->db->count_all_results($this->table);
    }

    /**
     * Sản phẩm đang khuyến mãi (Dành cho widget/slider)
     */
    public function product_sale($limit)
    {
        $this->_apply_default_filters();
        $this->db->where('price_sale >', 0);
        $this->db->where('price_sale < price');
        $this->db->order_by('id', 'desc');
        $this->db->limit($limit);
        return $this->db->get($this->table)->result_array();
    }

    /**
     * Danh sách sản phẩm khuyến mãi có phân trang và lọc giá
     */
    public function product_sale_list($limit, $first, $f, $od, $price_min = null, $price_max = null)
    {
        $this->_apply_default_filters();
        $this->db->where('price_sale >', 0);
        $this->db->where('price_sale < price');
        $this->_apply_price_filter($price_min, $price_max);
        $this->_apply_sort($f, $od);
        return $this->db->get($this->table, $limit, $first)->result_array();
    }

    /**
     * Đếm tổng số sản phẩm khuyến mãi
     */
    public function product_sale_count($price_min = null, $price_max = null)
    {
        $this->_apply_default_filters();
        $this->db->where('price_sale >', 0);
        $this->db->where('price_sale < price');
        $this->_apply_price_filter($price_min, $price_max);
        return $this->db->count_all_results($this->table);
    }

    /**
     * Sản phẩm bán chạy (cho slider/carousel)
     */
    public function product_selling($limit)
    {
        $this->_apply_default_filters();
        $this->db->order_by('number_buy', 'desc');
        $this->db->limit($limit);
        return $this->db->get($this->table)->result_array();
    }

    /**
     * Danh sách sản phẩm bán chạy có phân trang và lọc giá
     */
    public function product_selling_list($limit, $first, $f = 'number_buy', $od = 'desc', $price_min = null, $price_max = null)
    {
        $this->_apply_default_filters();
        $this->_apply_price_filter($price_min, $price_max);
        $this->_apply_sort($f, $od);
        return $this->db->get($this->table, $limit, $first)->result_array();
    }

    /**
     * Đếm tổng số sản phẩm bán chạy
     */
    public function product_selling_count($price_min = null, $price_max = null)
    {
        $this->_apply_default_filters();
        $this->_apply_price_filter($price_min, $price_max);
        return $this->db->count_all_results($this->table);
    }

    /**
     * Chi tiết sản phẩm qua Alias
     */
    public function product_detail($link)
    {     
        $this->_apply_default_filters();
        $this->db->where('alias', $link);
        return $this->db->get($this->table)->row_array();   
    }

    /**
     * Chi tiết sản phẩm qua ID
     */
    public function product_detail_id($id)
    { 
        $this->_apply_default_filters();
        $this->db->where('id', $id);
        return $this->db->get($this->table)->row_array();   
    }

    /**
     * Sản phẩm liên quan (Cùng danh mục, trừ chính nó)
     */
    public function product_cungloai($catid, $id, $limit)
    {
        $this->_apply_default_filters();
        $this->db->where('catid', $catid);
        $this->db->where('id !=', $id);
        $this->db->limit($limit);
        $this->db->order_by('id', 'random'); 
        return $this->db->get($this->table)->result_array();
    }

    /**
     * Xây dựng bộ lọc tìm kiếm dùng chung cho truy vấn danh sách và đếm tổng kết quả
     */
    private function _apply_search_filters($key, $key_alias)
    {
        $key = trim((string)$key);
        $key_alias = trim((string)$key_alias);

        $this->db->from($this->table);
        $this->db->join('categories', 'categories.id = ' . $this->table . '.catid AND categories.status = 1 AND categories.trash = 1', 'left');
        $this->db->join('categories as parent_cat', 'parent_cat.id = categories.parentid AND parent_cat.status = 1 AND parent_cat.trash = 1', 'left');

        $this->db->where($this->table . '.status', 1);
        $this->db->where($this->table . '.trash', 1);

        $words = array_values(array_filter(explode('-', $key_alias), function($w) {
            return strlen($w) > 1;
        }));

        $this->db->group_start();
        // 1. Tìm trong Tên & Alias sản phẩm
        $this->db->like($this->table . '.name', $key);
        if ($key_alias !== '') {
            $this->db->or_like($this->table . '.alias', $key_alias);
        }

        // 2. Tìm trong Tên danh mục con và danh mục cha (vd: "điện thoại")
        $this->db->or_like('categories.name', $key);
        $this->db->or_like('parent_cat.name', $key);

        // 3. Tìm khớp đồng thời từng từ khóa hợp lệ (tránh rỗng OR () và tránh sai ưu tiên AND/OR)
        if (!empty($words)) {
            $this->db->or_group_start();
            foreach ($words as $word) {
                $this->db->group_start();
                $this->db->like($this->table . '.alias', $word);
                $this->db->or_like('categories.link', $word);
                $this->db->or_like('parent_cat.link', $word);
                $this->db->group_end();
            }
            $this->db->group_end();
        }
        $this->db->group_end();
    }

    /**
     * Tìm kiếm sản phẩm (Tên, Alias hoặc Tên Danh Mục)
     * Cải tiến: JOIN với bảng categories để tìm kiếm thông minh theo nhóm
     */
    public function product_search($key, $key_alias, $limit, $first)
    {
        $this->db->select($this->table . '.*, categories.name as category_name');
        $this->_apply_search_filters($key, $key_alias);

        $this->db->order_by($this->table . '.id', 'desc');
        $this->db->limit($limit, $first);
        return $this->db->get()->result_array();
    }

    /**
     * Đếm sản phẩm tìm kiếm
     */
    public function product_search_count($key, $key_alias)
    {
        $this->_apply_search_filters($key, $key_alias);
        return $this->db->count_all_results();
    }

    /**
     * Lấy các phiên bản sản phẩm cùng series/dòng máy (ví dụ các dung lượng khác nhau)
     */
    public function get_product_variants($name, $current_id)
    {
        // Trích xuất tên gốc của dòng sản phẩm (bỏ dung lượng như 64GB, 128GB, 256GB, 512GB, 1TB)
        $clean_name = preg_replace('/\s*(16GB|32GB|64GB|128GB|256GB|512GB|1TB|2TB)\b/i', '', $name);
        $clean_name = trim($clean_name);

        $this->_apply_default_filters();
        $this->db->like('name', $clean_name, 'both');
        $this->db->order_by('price', 'asc');
        $products = $this->db->get($this->table)->result_array();

        if (empty($products)) {
            $current = $this->product_detail_id($current_id);
            return $current ? array($current) : array();
        }

        return $products;
    }

    /**
     * Tính tồn kho thực tế khả dụng (đã trừ đơn đang chờ duyệt / đang giao)
     */
    public function get_available_stock($product_id, $product_row = null)
    {
        if (!$product_row) {
            $product_row = $this->product_detail_id((int)$product_id);
        }
        if (!$product_row || (int)$product_row['status'] !== 1) {
            return 0;
        }
        $reserved_row = $this->db->select('COALESCE(SUM(oi.count), 0) as reserved_qty', FALSE)
                                 ->from('order_items oi')
                                 ->join('orders o', 'o.id = oi.order_id')
                                 ->where('oi.product_id', (int)$product_id)
                                 ->where('o.trash', 1)
                                 ->where_in('o.status', array(0, 1))
                                 ->get()
                                 ->row_array();
        $reserved = $reserved_row ? (int)$reserved_row['reserved_qty'] : 0;
        return max(0, (int)$product_row['number'] - (int)$product_row['number_buy'] - $reserved);
    }
}
