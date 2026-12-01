<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Reviews extends Admin_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('backend/Mreview');
        $this->load->model('backend/Msanpham');
        $this->data['com']='reviews';
    }

    public function index()
    {
        $this->load->library('phantrang');

        $search = $this->input->get('search', TRUE);
        $star   = $this->input->get('star', TRUE);
        $search = trim($search ? $search : '');
        $star   = ($star !== '' && $star !== null) ? trim($star) : '';

        $limit   = 10;
        $current = $this->phantrang->PageCurrent();
        $first   = $this->phantrang->PageFirst($limit, $current);
        $total   = $this->Mreview->review_count($search, $star);

        $url = 'admin/reviews';
        $queryString = array();
        if (!empty($search)) $queryString['search'] = $search;
        if ($star !== '') $queryString['star'] = $star;
        if (!empty($queryString)) {
            $url .= '?' . http_build_query($queryString);
        }

        $this->data['strphantrang'] = $this->phantrang->PagePer($total, $current, $limit, $url);
        $this->data['list']         = $this->Mreview->review_all($limit, $first, $search, $star);
        $this->data['search']       = $search;
        $this->data['star']         = $star;
        $this->data['total']        = $total;
        $this->data['view']         = 'index';
        $this->data['title']        = 'Quản lý Đánh giá & Bình luận';
        $this->load->view('backend/layout', $this->data);
    }

    private function _find_review($id)
    {
        return $this->db->where('id', (int)$id)
                        ->where('type', 'review')
                        ->get('posts')
                        ->row_array();
    }

    public function status($id)
    {
        $this->_check_super_admin();
        $row = $this->_find_review($id);
        if (!$row) {
            $this->session->set_flashdata('error', 'Đánh giá không tồn tại hoặc đã bị xóa!');
            redirect('admin/reviews');
            return;
        }

        $status = ($row['status'] == 1) ? 0 : 1;
        $mydata = array('status' => $status);
        $this->Mreview->review_update($mydata, $id);

        $customer_name = !empty($row['fullname']) ? $row['fullname'] : 'Khách hàng';
        $status_label = ($status == 1) ? 'Đã duyệt (Hiển thị)' : 'Chờ duyệt (Tạm ẩn)';
        $this->session->set_flashdata('success', 'Đã chuyển trạng thái đánh giá của [' . $customer_name . '] sang "' . $status_label . '" thành công!');

        $referer = $this->input->server('HTTP_REFERER');
        $qs = !empty($referer) ? parse_url($referer, PHP_URL_QUERY) : '';
        $target = 'admin/reviews' . (!empty($qs) ? '?' . $qs : '');
        redirect($target);
    }

    public function trash($id)
    {
        $this->_check_super_admin();
        $row = $this->_find_review($id);
        if (!$row) {
            $this->session->set_flashdata('error', 'Đánh giá không tồn tại!');
            redirect('admin/reviews', 'refresh');
            return;
        }
        $mydata= array('trash' => 0);
        $this->Mreview->review_update($mydata, $id);
        $this->session->set_flashdata('success', 'Xóa đánh giá vào thùng rác thành công');
        redirect('admin/reviews','refresh');
    }

    public function recyclebin()
    {
        $this->load->library('phantrang');
        $limit=10;
        $current=$this->phantrang->PageCurrent();
        $first=$this->phantrang->PageFirst($limit, $current);
        $total=$this->Mreview->review_trash_count();
        $this->data['strphantrang']=$this->phantrang->PagePer($total, $current, $limit, $url='admin/reviews/recyclebin');
        $this->data['list']=$this->Mreview->review_trash($limit, $first);
        $this->data['view']='recyclebin';
        $this->data['title']='Thùng rác đánh giá';
        $this->load->view('backend/layout', $this->data);
    }

    public function restore($id)
    {
        $this->_check_super_admin();
        $row = $this->_find_review($id);
        if (!$row) {
            $this->session->set_flashdata('error', 'Đánh giá không tồn tại!');
            redirect('admin/reviews/recyclebin', 'refresh');
            return;
        }
        $mydata= array('trash' => 1);
        $this->Mreview->review_update($mydata, $id);
        $this->session->set_flashdata('success', 'Khôi phục đánh giá thành công');
        redirect('admin/reviews/recyclebin','refresh');
    }

    public function delete($id)
    {
        $this->_check_super_admin();
        $row = $this->_find_review($id);
        if (!$row) {
            $this->session->set_flashdata('error', 'Đánh giá không tồn tại!');
            redirect('admin/reviews/recyclebin', 'refresh');
            return;
        }
        $this->Mreview->review_delete($id);
        $this->session->set_flashdata('success', 'Xóa vĩnh viễn đánh giá thành công');
        redirect('admin/reviews/recyclebin','refresh');
    }
}