<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * @property CI_Session $session
 * @property CI_Loader $load
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property Mlienhe $Mlienhe
 * @property Mnguoidung $Mnguoidung
 * @property Mdonhang $Mdonhang
 * @property Phantrang $phantrang
 * @property array $data
 */
class Coupon extends Admin_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('backend/Mgiamgia');
		$this->data['com'] = 'coupon';
	}

	public function index()
	{
		$this->load->library('phantrang');

		$search = $this->input->get('search', TRUE);
		$search = trim($search ? $search : '');

		$limit = 10;
		$current = $this->phantrang->PageCurrent();
		$first = $this->phantrang->PageFirst($limit, $current);
		$total = $this->Mgiamgia->coupon_count($search);

		$url = 'admin/coupon';
		if (!empty($search)) {
			$url .= '?search=' . urlencode($search);
		}

		$this->data['strphantrang'] = $this->phantrang->PagePer($total, $current, $limit, $url);
		$this->data['list']         = $this->Mgiamgia->coupon_all($limit, $first, $search);
		$this->data['search']       = $search;
		$this->data['total']        = $total;
		$this->data['view']         = 'index';
		$this->data['title']        = 'Danh sách mã giảm giá';
		$this->load->view('backend/layout', $this->data);
	}

	public function insert()
	{
		$this->_check_super_admin();
		$today = date('Y-m-d H:i:s');
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->form_validation->set_rules('discount', 'Số tiền giảm giá', 'required|integer|greater_than[0]');
		$this->form_validation->set_rules('limit_number', 'Số lần giới hạn nhập', 'required|integer|greater_than[0]');
		$this->form_validation->set_rules('payment_limit', 'Số tiền đơn hàng tối thiểu', 'required|numeric|greater_than_equal_to[0]');
		$this->form_validation->set_rules('expiration_date', 'Ngày hết hạn', 'required');
		$this->form_validation->set_rules('code', 'Tên mã giảm giá', 'required|trim|is_unique[coupons.code]|min_length[5]|max_length[10]');
		if ($this->form_validation->run() == TRUE) 
		{
			$status_val = (int)$this->input->post('status');
			$mydata= array(
				'code'            => trim((string)$this->input->post('code', TRUE)),
				'discount'        => (int)$this->input->post('discount'),
				'limit_number'    => (int)$this->input->post('limit_number'), 
				'payment_limit'   => (int)$this->input->post('payment_limit'), 
				'expiration_date' => trim((string)$this->input->post('expiration_date', TRUE)),
				'description'     => trim((string)$this->input->post('description', TRUE)),
				'number_used'     => 0,
				'created_at'      => $today,
				'orders'          => 1,
				'trash'           => 1,
				'status'          => in_array($status_val, [0, 1], true) ? $status_val : 1
			);
			$this->Mgiamgia->coupon_insert($mydata);
			$this->session->set_flashdata('success', 'Thêm mã giảm giá thành công');
			redirect('admin/coupon','refresh');
		} 
		else 
		{
			$this->data['view']='insert';
			$this->data['title']='Thêm Mã giảm giá mới';
        	$this->load->view('backend/layout', $this->data);
		}
	}

	public function update($id)
	{
		$this->_check_super_admin();
		$this->data['row']=$this->Mgiamgia->coupon_detail($id);
		if(!$this->data['row']) {
			$this->session->set_flashdata('error', 'Mã giảm giá không tồn tại hoặc đã bị xóa!');
			redirect('admin/coupon','refresh');
			return;
		}
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->form_validation->set_rules('discount', 'Số tiền giảm giá', 'required|integer|greater_than[0]');
		$this->form_validation->set_rules('limit_number', 'Số lần giới hạn nhập', 'required|integer|greater_than[0]');
		$this->form_validation->set_rules('payment_limit', 'Số tiền đơn hàng tối thiểu', 'required|numeric|greater_than_equal_to[0]');
		$this->form_validation->set_rules('expiration_date', 'Ngày hết hạn', 'required');
		$this->form_validation->set_rules('code', 'Tên mã giảm giá', 'required|trim|min_length[5]|max_length[10]');
		if ($this->form_validation->run() == TRUE) 
		{
			$new_code = trim((string)$this->input->post('code', TRUE));
			$dup = $this->db->where('code', $new_code)->where('id !=', (int)$id)->count_all_results('coupons');
			if ($dup > 0) {
				$this->session->set_flashdata('error', 'Mã giảm giá [' . htmlspecialchars($new_code) . '] đã tồn tại!');
				$this->data['view']='update';
				$this->data['title']='Cập nhật mã giảm giá';
				$this->load->view('backend/layout', $this->data);
				return;
			}
			$status_val = (int)$this->input->post('status');
			$mydata= array(
				'code'            => $new_code,
				'discount'        => (int)$this->input->post('discount'),
				'limit_number'    => (int)$this->input->post('limit_number'), 
				'payment_limit'   => (int)$this->input->post('payment_limit'), 
				'expiration_date' => trim((string)$this->input->post('expiration_date', TRUE)),
				'description'     => trim((string)$this->input->post('description', TRUE)),
				'status'          => in_array($status_val, [0, 1], true) ? $status_val : 1
			);
			$this->Mgiamgia->coupon_update($mydata, $id);
			$this->session->set_flashdata('success', 'Cập nhật mã giảm giá thành công');
			redirect('admin/coupon','refresh');
			return;
		}
		$this->data['view']='update';
		$this->data['title']='Cập nhật mã giảm giá';
		$this->load->view('backend/layout', $this->data);
	}

	public function status($id)
	{
		$this->_check_super_admin();
		$row = $this->Mgiamgia->coupon_detail($id);
		if(!$row) {
			$this->session->set_flashdata('error', 'Mã giảm giá không tồn tại hoặc đã bị xóa!');
			redirect('admin/coupon');
			return;
		}

		$status = ($row['status'] == 1) ? 0 : 1;
		$mydata = array('status' => $status);
		$this->Mgiamgia->coupon_update($mydata, $id);

		$status_label = ($status == 1) ? 'Kích hoạt hoạt động' : 'Tạm khóa';
		$this->session->set_flashdata('success', 'Đã chuyển mã giảm giá [' . $row['code'] . '] sang trạng thái ' . $status_label . ' thành công!');
		redirect('admin/coupon');
	}

	public function trash($id)
	{
		$this->_check_super_admin();
		$row = $this->Mgiamgia->coupon_detail($id);
		if(!$row) {
			$this->session->set_flashdata('error', 'Mã giảm giá không tồn tại hoặc đã bị xóa!');
			redirect('admin/coupon');
			return;
		}
		$mydata= array('trash' => 0);
		$this->Mgiamgia->coupon_update($mydata, $id);
		$this->session->set_flashdata('success', 'Xóa mã giảm giá vào thùng rác thành công');
		redirect('admin/coupon','refresh');
	}

	public function recyclebin()
	{
		$this->load->library('phantrang');
		$limit=10;
		$current=$this->phantrang->PageCurrent();
		$first=$this->phantrang->PageFirst($limit, $current);
		$total=$this->Mgiamgia->coupon_trash_count();
		$this->data['strphantrang']=$this->phantrang->PagePer($total, $current, $limit, $url='admin/coupon/recyclebin');
		$this->data['list']=$this->Mgiamgia->coupon_trash($limit, $first);
		$this->data['view']='recyclebin';
		$this->data['title']='Thùng rác mã giảm giá';
		$this->load->view('backend/layout', $this->data);
	}

	public function restore($id)
	{
		$this->_check_super_admin();
		$row = $this->db->where('id', (int)$id)->get('coupons')->row_array();
		if(!$row) {
			$this->session->set_flashdata('error', 'Mã giảm giá không tồn tại!');
			redirect('admin/coupon/recyclebin','refresh');
			return;
		}
		$this->Mgiamgia->coupon_restore($id);
		$this->session->set_flashdata('success', 'Khôi phục mã giảm giá thành công');
		redirect('admin/coupon/recyclebin','refresh');
	}
	public function delete($id)
	{
		$this->_check_super_admin();
		$row = $this->db->where('id', (int)$id)->get('coupons')->row_array();
		if(!$row) {
			$this->session->set_flashdata('error', 'Mã giảm giá không tồn tại!');
			redirect('admin/coupon/recyclebin','refresh');
			return;
		}
		$used_orders = $this->db->where('coupon', (int)$id)->count_all_results('orders');
		if($used_orders > 0) {
			$this->session->set_flashdata('error', 'Mã giảm giá này đang gắn với đơn hàng, không thể xóa vĩnh viễn!');
			redirect('admin/coupon/recyclebin','refresh');
			return;
		}
		$this->Mgiamgia->coupon_delete($id);
		$this->session->set_flashdata('success', 'Xóa mã giảm giá thành công');
		redirect('admin/coupon/recyclebin','refresh');
	}

}
