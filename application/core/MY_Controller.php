<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * MY_Controller - Lớp cơ sở cho toàn bộ ứng dụng
 */
class MY_Controller extends CI_Controller {
    
    public $data = array();

    public function __construct() {
        parent::__construct();
        
        // Nạp các Model/Library dùng chung cho toàn hệ thống
        $this->load->model('frontend/Mdanhmuc');
        $this->load->model('frontend/Msanpham');
        $this->load->model('backend/Mnhacungcap'); // Nạp để lấy tên thương hiệu
        $this->load->library('session');
    }
}

/**
 * Controller dùng chung cho tất cả các trang Admin
 */
class Admin_Controller extends CI_Controller {
    public $data = array();

    public function __construct() {
        parent::__construct();

        // 1. Kiểm tra đăng nhập Admin tập trung tại đây
        $sessionAdmin = $this->session->userdata('sessionadmin');
        if (empty($sessionAdmin) || empty($sessionAdmin['id'])) {
            redirect('admin/user/login', 'location', 302);
            exit;
        }

        // 2. Đối soát lại tài khoản quản trị với DB theo thời gian thực (Chỉ cho phép Admin role = 1)
        $adminUser = $this->db->select('id, fullname, username, email, phone, address, gender, role, img, status, trash')
                              ->where('id', (int)$sessionAdmin['id'])
                              ->where('trash', 1)
                              ->where('status', 1)
                              ->where('role', 1)
                              ->get('users')
                              ->row_array();
        if (empty($adminUser)) {
            $this->session->unset_userdata(['sessionadmin', 'id', 'fullname', 'img']);
            redirect('admin/user/login', 'location', 302);
            exit;
        }
        $this->data['user'] = $adminUser;

        // 3. Nạp các Model chuyên dùng cho Admin
        $this->load->model('backend/Mdonhang');
    }
}
