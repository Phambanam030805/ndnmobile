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
class Producer extends Admin_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('backend/Mnhacungcap');
		$this->load->model('backend/Mnguoidung');
		$this->data['com'] = 'producer';
	}

	public function index(){
		$this->load->library('phantrang');

		$search = $this->input->get('search', TRUE);
		$search = trim($search ? $search : '');

		$limit = 15;
		$current = $this->phantrang->PageCurrent();
		$first = $this->phantrang->PageFirst($limit, $current);
		$total = $this->Mnhacungcap->producer_count($search);

		$url = 'admin/producer';
		if (!empty($search)) {
			$url .= '?search=' . urlencode($search);
		}

		$this->data['strphantrang'] = $this->phantrang->PagePer($total, $current, $limit, $url);
		$this->data['list']         = $this->Mnhacungcap->producer_all($limit, $first, $search);
		$this->data['search']       = $search;
		$this->data['total']        = $total;
		$this->data['view']         = 'index';
		$this->data['title']        = 'Danh sách nhà cung cấp';
		$this->load->view('backend/layout', $this->data);
	}

	public function insert(){
		$this->_check_super_admin();
		$d=getdate();
		$today=$d['year']."/".$d['mon']."/".$d['mday']." ".$d['hours'].":".$d['minutes'].":".$d['seconds'];
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->library('alias');
		$this->form_validation->set_rules('name', 'Tên nhà cung cấp', 'required|trim|is_unique[suppliers.name]');
		$this->form_validation->set_rules('code', 'Mã code', 'required|trim|is_unique[suppliers.code]');
		$this->form_validation->set_rules('keyword', 'Từ khóa', 'required|trim');
		if ($this->form_validation->run() == TRUE){
			$status_val = (int)$this->input->post('status');
			$mydata= array(
				'name'       => trim((string)$this->input->post('name', TRUE)), 
				'code'       => trim((string)$this->input->post('code', TRUE)), 
				'keyword'    => trim((string)$this->input->post('keyword', TRUE)),
				'created_at' => $today,
				'updated_at' => $today,
				'trash'      => 1,
				'status'     => in_array($status_val, [0, 1], true) ? $status_val : 1
			);
			$this->Mnhacungcap->producer_insert($mydata);
			$this->session->set_flashdata('success', 'Thêm nhà cung cấp thành công');
			redirect('admin/producer','refresh');
		}else{
			$this->data['view']='insert';
			$this->data['title']='Thêm nhà cung cấp';
        	$this->load->view('backend/layout', $this->data);
		}
	}

	public function update($id){
		$this->_check_super_admin();
		$this->data['row']=$this->Mnhacungcap->producer_detail($id);
		if(!$this->data['row']){
			$this->session->set_flashdata('error', 'Nhà cung cấp không tồn tại hoặc đã bị xóa!');
			redirect('admin/producer','refresh');
			return;
		}
		$d=getdate();
		$today=$d['year']."/".$d['mon']."/".$d['mday']." ".$d['hours'].":".$d['minutes'].":".$d['seconds'];
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->library('alias');

		$this->form_validation->set_rules('name', 'Tên nhà cung cấp', 'required|trim');
		if ($this->input->post('code') !== NULL) {
			$this->form_validation->set_rules('code', 'Mã code', 'required|trim');
		}
		$this->form_validation->set_rules('keyword', 'Từ khóa', 'required|trim');
		if ($this->form_validation->run() == TRUE) {
			$code_post = trim((string)$this->input->post('code', TRUE));
			$code_val = ($code_post !== '') ? $code_post : $this->data['row']['code'];
			$status_val = (int)$this->input->post('status');
			$mydata= array(
				'name'       => trim((string)$this->input->post('name', TRUE)), 
				'code'       => $code_val, 
				'keyword'    => trim((string)$this->input->post('keyword', TRUE)),
				'updated_at' => $today,
				'status'     => in_array($status_val, [0, 1], true) ? $status_val : 1
			);
			$this->Mnhacungcap->producer_update($mydata, $id);
			$this->session->set_flashdata('success', 'Cập nhật nhà cung cấp thành công');
			redirect('admin/producer/','refresh');
			return;
		} 
		$this->data['view']='update';
		$this->data['title']='Cập nhật nhà cung cấp';
		$this->load->view('backend/layout', $this->data);
	}

	public function status($id){
		$this->_check_super_admin();
		$row=$this->Mnhacungcap->producer_detail($id);
		if(!$row) {
			$this->session->set_flashdata('error', 'Nhà cung cấp không tồn tại hoặc đã bị xóa!');
			redirect('admin/producer/','refresh');
			return;
		}
		$status=($row['status']==1)?0:1;
		$mydata= array('status' => $status);
		$this->Mnhacungcap->producer_update($mydata, $id);
		$status_label = ($status == 1) ? 'Đang hợp tác' : 'Tạm ngưng hợp tác';
		$this->session->set_flashdata('success', 'Đã chuyển nhà cung cấp [' . $row['name'] . '] sang trạng thái ' . $status_label . ' thành công!');
		redirect('admin/producer/','refresh');
	}

	public function recyclebin(){
		$this->load->library('phantrang');
		$limit=10;
		$current=$this->phantrang->PageCurrent();
		$first=$this->phantrang->PageFirst($limit, $current);
		$total=$this->Mnhacungcap->producer_trash_count();
		$this->data['strphantrang']=$this->phantrang->PagePer($total, $current, $limit, $url='admin/producer/recyclebin');
		$this->data['list']=$this->Mnhacungcap->producer_trash($limit, $first);
		$this->data['view']='recyclebin';
		$this->data['title']='Thùng rác nhà cung cấp';
		$this->load->view('backend/layout', $this->data);
	}

	public function trash($id){
		$this->_check_super_admin();
		$row = $this->Mnhacungcap->producer_detail($id);
		if(!$row) {
			$this->session->set_flashdata('error', 'Nhà cung cấp không tồn tại hoặc đã bị xóa!');
			redirect('admin/producer','refresh');
			return;
		}
		$this->db->group_start()->where('producer_id', (int)$id)->or_where('producer', (int)$id)->group_end();
		$this->db->where('trash', 1);
		$used_products = $this->db->count_all_results('products');
		if($used_products > 0) {
			$this->session->set_flashdata('error', 'Nhà cung cấp này đang có sản phẩm liên kết, không thể đưa vào thùng rác!');
			redirect('admin/producer','refresh');
			return;
		}
		$mydata= array('trash' => 0);
		$this->Mnhacungcap->producer_update($mydata, $id);
		$this->session->set_flashdata('success', 'Xóa nhà cung cấp vào thùng rác thành công');
		redirect('admin/producer','refresh');
	}

	public function restore($id)
	{
		$this->_check_super_admin();
		$row = $this->db->where('id', (int)$id)->get('suppliers')->row_array();
		if(!$row) {
			$this->session->set_flashdata('error', 'Nhà cung cấp không tồn tại!');
			redirect('admin/producer/recyclebin','refresh');
			return;
		}
		$this->Mnhacungcap->producer_restore($id);
		$this->session->set_flashdata('success', 'Khôi phục nhà cung cấp thành công');
		redirect('admin/producer/recyclebin','refresh');
	}
	public function delete($id)
	{
		$this->_check_super_admin();
		$row = $this->db->where('id', (int)$id)->get('suppliers')->row_array();
		if(!$row) {
			$this->session->set_flashdata('error', 'Nhà cung cấp không tồn tại!');
			redirect('admin/producer/recyclebin','refresh');
			return;
		}
		$this->db->group_start()->where('producer_id', (int)$id)->or_where('producer', (int)$id)->group_end();
		$used_products = $this->db->count_all_results('products');
		if($used_products > 0) {
			$this->session->set_flashdata('error', 'Không thể xóa vĩnh viễn vì vẫn còn sản phẩm thuộc nhà cung cấp này!');
			redirect('admin/producer/recyclebin','refresh');
			return;
		}
		$this->Mnhacungcap->producer_delete($id);
		$this->session->set_flashdata('success', 'Xóa nhà cung cấp thành công');
		redirect('admin/producer/recyclebin','refresh');
	}

}
